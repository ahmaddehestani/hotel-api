<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\HotelChildAgeRange;
use App\Models\Room;
use App\Models\RoomDailyPrice;
use App\Models\RoomMealPlan;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PricingService
{
    public const MAX_AMOUNT = 9_000_000_000_000_000;
    public const BUSINESS_TIMEZONE = 'Asia/Tehran';

    public function calendar(RoomMealPlan $plan, string $from, string $to): array
    {
        $dates = $this->dateRange($from, $to, 366);
        $records = $plan->dailyPrices()->with('childPrices')->whereBetween('date', [$from, $to])->get()->keyBy(fn (RoomDailyPrice $rate) => $rate->date->format('Y-m-d'));

        return array_map(function (string $date) use ($records): array {
            $rate = $records->get($date);
            return ['date' => $date, 'original_price' => $rate?->original_price, 'final_price' => $rate?->final_price,
                'discount_percent' => $rate ? $this->discountPercent((int) $rate->original_price, (int) $rate->final_price) : null,
                'extra_person_price' => $rate?->extra_person_price,
                'child_prices' => $rate ? $rate->childPrices->map(fn ($child) => ['age_range_id' => $child->age_range_id,
                    'min_age' => $child->min_age, 'max_age' => $child->max_age, 'price' => $child->price])->values()->all() : null];
        }, $dates);
    }

    public function quote(RoomMealPlan $plan, string $checkIn, string $checkOut): array
    {
        $start = CarbonImmutable::createFromFormat('!Y-m-d', $checkIn, self::BUSINESS_TIMEZONE);
        $end = CarbonImmutable::createFromFormat('!Y-m-d', $checkOut, self::BUSINESS_TIMEZONE);
        $nights = (int) $start->diffInDays($end);
        if ($nights < 1 || $nights > 60) throw ValidationException::withMessages(['check_out' => 'The stay must contain between 1 and 60 nights.']);
        if ($start->toDateString() < CarbonImmutable::today(self::BUSINESS_TIMEZONE)->toDateString()) {
            throw ValidationException::withMessages(['check_in' => 'The check-in date cannot be in the past.']);
        }

        $rows = $plan->dailyPrices()->with('childPrices')->where('date', '>=', $checkIn)->where('date', '<', $checkOut)->orderBy('date')->get()->keyBy(fn ($rate) => $rate->date->format('Y-m-d'));
        $daily = [];
        $total = 0;
        $complete = true;
        for ($date = $start; $date->lt($end); $date = $date->addDay()) {
            $key = $date->toDateString();
            $rate = $rows->get($key);
            if (! $rate) {
                $complete = false;
                $daily[] = ['date' => $key, 'original_price' => null, 'final_price' => null, 'discount_percent' => null, 'extra_person_price' => null, 'child_prices' => null];
                continue;
            }
            $total += (int) $rate->final_price;
            $daily[] = ['date' => $key, 'original_price' => $rate->original_price, 'final_price' => $rate->final_price,
                'discount_percent' => $this->discountPercent((int) $rate->original_price, (int) $rate->final_price),
                'extra_person_price' => $rate->extra_person_price,
                'child_prices' => $rate->childPrices->map(fn ($child) => ['age_range_id' => $child->age_range_id, 'min_age' => $child->min_age, 'max_age' => $child->max_age, 'price' => $child->price])->values()->all()];
        }

        return ['room_id' => $plan->room_id, 'room_meal_plan_id' => $plan->id, 'check_in' => $checkIn, 'check_out' => $checkOut,
            'nights' => $nights, 'currency' => 'TOMAN', 'total_price' => $complete ? $total : null,
            'average_nightly_price' => $complete ? intdiv($total, $nights) + ((($total % $nights) * 2 >= $nights) ? 1 : 0) : null,
            'is_complete' => $complete, 'daily_prices' => $daily];
    }

    public function saveDay(Hotel $hotel, Room $room, RoomMealPlan $plan, string $date, array $data): RoomDailyPrice
    {
        return DB::transaction(fn () => $this->saveDayLocked($hotel, $room, $plan, $date, $data));
    }

    public function bulkUpsert(Hotel $hotel, Room $room, RoomMealPlan $plan, array $data): int
    {
        $dates = $this->selectedDates($data['from'], $data['to'], $data['weekdays'] ?? null);
        if ($dates === []) throw ValidationException::withMessages(['weekdays' => 'The selected weekdays do not occur in the requested date range.']);
        foreach ($dates as $date) $this->assertNotPast($date, 'from');

        return DB::transaction(function () use ($hotel, $room, $plan, $data, $dates): int {
            $this->lockPlan($hotel, $room, $plan);
            $count = 0;
            foreach ($dates as $date) {
                $attributes = array_intersect_key($data, array_flip(['original_price', 'final_price', 'extra_person_price', 'child_prices']));
                $this->saveDayLocked($hotel, $room, $plan, $date, $attributes, true);
                $count++;
            }
            return $count;
        });
    }

    public function deleteDay(Hotel $hotel, Room $room, RoomMealPlan $plan, string $date): bool
    {
        $this->assertNotPast($date, 'date');
        return DB::transaction(function () use ($hotel, $room, $plan, $date): bool {
            $this->lockPlan($hotel, $room, $plan);
            return (bool) $plan->dailyPrices()->whereDate('date', $date)->lockForUpdate()->first()?->delete();
        });
    }

    public function bulkDelete(Hotel $hotel, Room $room, RoomMealPlan $plan, array $data): int
    {
        $dates = $this->selectedDates($data['from'], $data['to'], $data['weekdays'] ?? null);
        foreach ($dates as $date) $this->assertNotPast($date, 'from');
        return DB::transaction(function () use ($hotel, $room, $plan, $dates): int {
            $this->lockPlan($hotel, $room, $plan);
            return $plan->dailyPrices()->whereIn('date', $dates)->lockForUpdate()->get()->each->delete()->count();
        });
    }

    public function createAgeRange(Hotel $hotel, array $data): HotelChildAgeRange
    {
        return DB::transaction(function () use ($hotel, $data): HotelChildAgeRange {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $this->assertNoAgeOverlap($hotel, $data['min_age'], $data['max_age']);
            return $hotel->childAgeRanges()->create($data);
        });
    }

    public function updateAgeRange(Hotel $hotel, HotelChildAgeRange $range, array $data): HotelChildAgeRange
    {
        return DB::transaction(function () use ($hotel, $range, $data): HotelChildAgeRange {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $locked = $hotel->childAgeRanges()->whereKey($range->getKey())->lockForUpdate()->firstOrFail();
            $min = $data['min_age'] ?? $locked->min_age;
            $max = $data['max_age'] ?? $locked->max_age;
            $this->assertNoAgeOverlap($hotel, $min, $max, $locked->getKey());
            $locked->fill(['min_age' => $min, 'max_age' => $max])->save();
            return $locked->refresh();
        });
    }

    public function deleteAgeRange(Hotel $hotel, HotelChildAgeRange $range): void
    {
        DB::transaction(function () use ($hotel, $range): void {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $hotel->childAgeRanges()->whereKey($range->getKey())->firstOrFail()->delete();
        });
    }

    public function discountPercent(int $original, int $final): int
    {
        if ($original <= 0 || $final >= $original) return 0;
        return intdiv((($original - $final) * 100) + intdiv($original, 2), $original);
    }

    public function dateRange(string $from, string $to, int $maxDays): array
    {
        $start = CarbonImmutable::createFromFormat('!Y-m-d', $from, self::BUSINESS_TIMEZONE);
        $end = CarbonImmutable::createFromFormat('!Y-m-d', $to, self::BUSINESS_TIMEZONE);
        $days = (int) $start->diffInDays($end) + 1;
        if ($start->gt($end) || $days > $maxDays) throw ValidationException::withMessages(['to' => "The date range must be ordered and no longer than {$maxDays} days."]);
        $dates = [];
        for ($date = $start; $date->lte($end); $date = $date->addDay()) $dates[] = $date->toDateString();
        return $dates;
    }

    private function saveDayLocked(Hotel $hotel, Room $room, RoomMealPlan $plan, string $date, array $data, bool $alreadyLocked = false): RoomDailyPrice
    {
        $this->assertNotPast($date, 'date');
        if (! $alreadyLocked) $this->lockPlan($hotel, $room, $plan);
        $rate = $plan->dailyPrices()->whereDate('date', $date)->lockForUpdate()->first();
        if (! $rate && (! array_key_exists('original_price', $data) || ! array_key_exists('final_price', $data))) {
            throw ValidationException::withMessages(['original_price' => 'A new daily price requires original_price and final_price.']);
        }
        $original = (int) ($data['original_price'] ?? $rate?->original_price);
        $final = (int) ($data['final_price'] ?? $rate?->final_price);
        if ($original < 0 || $final < 0 || $original > self::MAX_AMOUNT || $final > self::MAX_AMOUNT || $original < $final) {
            throw ValidationException::withMessages(['final_price' => 'Prices must be non-negative, within the supported integer range, and original_price must be at least final_price.']);
        }

        $rate ??= new RoomDailyPrice(['date' => $date]);
        $rate->fill(array_intersect_key($data, array_flip(['original_price', 'final_price', 'extra_person_price'])));
        $rate->room_meal_plan_id = $plan->getKey();
        $rate->date = $date;
        $rate->save();

        if (array_key_exists('child_prices', $data)) {
            if ($data['child_prices'] === null) throw ValidationException::withMessages(['child_prices' => 'child_prices must be an array; use an empty array to clear the saved values.']);
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $ranges = $hotel->childAgeRanges()->get()->keyBy('id');
            $rate->childPrices()->delete();
            foreach ($data['child_prices'] as $entry) {
                $range = $ranges->get($entry['age_range_id']);
                if (! $range) throw ValidationException::withMessages(['child_prices' => 'Every child age range must belong to this hotel.']);
                if ($entry['price'] < 0 || $entry['price'] > self::MAX_AMOUNT) throw ValidationException::withMessages(['child_prices' => 'Child prices must be non-negative and within the supported integer range.']);
                $rate->childPrices()->create(['age_range_id' => $range->getKey(), 'min_age' => $range->min_age, 'max_age' => $range->max_age, 'price' => $entry['price']]);
            }
        }

        $now = now('UTC');
        DB::table('rooms')->where('id', $room->getKey())->whereNull('first_priced_at')->update(['first_priced_at' => $now]);
        DB::table('room_meal_plans')->where('id', $plan->getKey())->whereNull('first_priced_at')->update(['first_priced_at' => $now]);

        return $rate->load('childPrices');
    }

    private function lockPlan(Hotel $hotel, Room $room, RoomMealPlan $plan): void
    {
        $scopedRoom = $hotel->rooms()->whereKey($room->getKey())->lockForUpdate()->firstOrFail();
        $scopedRoom->mealPlans()->whereKey($plan->getKey())->lockForUpdate()->firstOrFail();
    }

    private function assertNoAgeOverlap(Hotel $hotel, int $min, int $max, ?int $ignore = null): void
    {
        if ($min > $max) throw ValidationException::withMessages(['max_age' => 'max_age must be greater than or equal to min_age.']);
        $query = $hotel->childAgeRanges()->where('min_age', '<=', $max)->where('max_age', '>=', $min);
        if ($ignore !== null) $query->where('id', '<>', $ignore);
        if ($query->exists()) throw ValidationException::withMessages(['min_age' => 'Child age ranges cannot overlap.']);
    }

    private function selectedDates(string $from, string $to, ?array $weekdays): array
    {
        $dates = $this->dateRange($from, $to, 365);
        if ($weekdays === null) return $dates;
        return array_values(array_filter($dates, static fn (string $date): bool => in_array((int) CarbonImmutable::createFromFormat('!Y-m-d', $date)->dayOfWeekIso, $weekdays, true)));
    }

    private function assertNotPast(string $date, string $field): void
    {
        if ($date < CarbonImmutable::today(self::BUSINESS_TIMEZONE)->toDateString()) {
            throw ValidationException::withMessages([$field => 'Past daily prices cannot be created, updated, or deleted.']);
        }
    }
}
