<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomMealPlan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomManagementService
{
    public function createRoom(Hotel $hotel, array $data): Room
    {
        return DB::transaction(function () use ($hotel, $data): Room {
            $plans = $data['meal_plans'];
            unset($data['meal_plans'], $data['hotel_id']);
            $roomIsActive = $data['is_active'] ?? true;
            $hasActivePlan = collect($plans)->contains(static fn (array $plan): bool => $plan['is_active'] ?? true);
            if ($roomIsActive && ! $hasActivePlan) {
                throw ValidationException::withMessages(['meal_plans' => 'اتاق فعال باید حداقل یک وعده غذایی فعال داشته باشد.']);
            }
            $room = $hotel->rooms()->create($data);
            $room->mealPlans()->createMany(array_map(static fn (array $plan): array => [
                'name' => $plan['meal_plan_type'], 'description' => null,
                'meal_plan_type' => $plan['meal_plan_type'], 'is_active' => $plan['is_active'] ?? true,
                'base_price' => $plan['base_price'] ?? null,
                'sort_order' => $plan['sort_order'] ?? 0,
            ], $plans));
            return $room->load(['featuredImageMedia', 'mealPlans' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);
        });
    }

    public function updateRoom(Hotel $hotel, Room $room, array $data): Room
    {
        return DB::transaction(function () use ($hotel, $room, $data): Room {
            $locked = $hotel->rooms()->whereKey($room->getKey())->lockForUpdate()->firstOrFail();
            unset($data['hotel_id'], $data['meal_plans']);
            $locked->fill($data);
            if ($locked->is_active && ! $locked->mealPlans()->where('is_active', true)->exists()) {
                throw ValidationException::withMessages(['is_active' => 'اتاق فعال باید حداقل یک وعده غذایی فعال داشته باشد.']);
            }
            $locked->save();
            return $locked->refresh()->load(['featuredImageMedia', 'mealPlans' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);
        });
    }

    public function createMealPlan(Room $room, array $data): RoomMealPlan
    {
        return DB::transaction(function () use ($room, $data): RoomMealPlan {
            $locked = Room::query()->lockForUpdate()->findOrFail($room->getKey());
            unset($data['room_id']);
            $data['name'] = $data['meal_plan_type'];
            $data['description'] = null;
            return $locked->mealPlans()->create($data);
        });
    }

    public function updateMealPlan(Room $room, RoomMealPlan $mealPlan, array $data): RoomMealPlan
    {
        return DB::transaction(function () use ($room, $mealPlan, $data): RoomMealPlan {
            $lockedRoom = Room::query()->lockForUpdate()->findOrFail($room->getKey());
            $lockedPlan = $lockedRoom->mealPlans()->whereKey($mealPlan->getKey())->lockForUpdate()->firstOrFail();
            unset($data['room_id']);
            if (array_key_exists('meal_plan_type', $data)) $data['name'] = $data['meal_plan_type'];
            if ($lockedPlan->first_priced_at !== null && isset($data['meal_plan_type']) && $data['meal_plan_type'] !== $lockedPlan->meal_plan_type->value) {
                throw ValidationException::withMessages(['meal_plan_type' => 'نوع وعده غذایی دارای سابقه قیمت‌گذاری قابل تغییر نیست.']);
            }
            $lockedPlan->fill($data);
            if ($lockedRoom->is_active && $lockedPlan->is_active === false && $lockedPlan->isDirty('is_active') && $lockedRoom->mealPlans()->where('is_active', true)->count() <= 1) {
                throw ValidationException::withMessages(['is_active' => 'اتاق فعال باید حداقل یک وعده غذایی فعال را حفظ کند.']);
            }
            $lockedPlan->save();
            return $lockedPlan->refresh();
        });
    }

    public function deleteMealPlan(Room $room, RoomMealPlan $mealPlan): void
    {
        DB::transaction(function () use ($room, $mealPlan): void {
            $lockedRoom = Room::query()->lockForUpdate()->findOrFail($room->getKey());
            $plan = $lockedRoom->mealPlans()->whereKey($mealPlan->getKey())->lockForUpdate()->firstOrFail();
            if ($plan->first_priced_at !== null) throw ValidationException::withMessages(['meal_plan' => 'وعده غذایی دارای سابقه قیمت‌گذاری قابل حذف نیست.']);
            if ($lockedRoom->mealPlans()->count() <= 1) throw ValidationException::withMessages(['meal_plans' => 'اتاق باید حداقل یک وعده غذایی داشته باشد.']);
            if ($lockedRoom->is_active && $plan->is_active && $lockedRoom->mealPlans()->where('is_active', true)->count() <= 1) {
                throw ValidationException::withMessages(['meal_plans' => 'اتاق فعال باید حداقل یک وعده غذایی فعال را حفظ کند.']);
            }
            $plan->delete();
        });
    }

    public function deleteRoom(Hotel $hotel, Room $room): void
    {
        DB::transaction(function () use ($hotel, $room): void {
            $locked = $hotel->rooms()->whereKey($room->getKey())->lockForUpdate()->firstOrFail();
            if ($locked->first_priced_at !== null) throw ValidationException::withMessages(['room' => 'اتاق دارای سابقه قیمت‌گذاری قابل حذف نیست.']);
            $locked->delete();
        });
    }
}
