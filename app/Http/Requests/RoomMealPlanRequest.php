<?php

namespace App\Http\Requests;

use App\Enums\MealPlanType;
use App\Models\Room;
use Illuminate\Validation\Rule;

class RoomMealPlanRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $room = $this->route('room');
        if ($room instanceof Room) $this->merge(['room_id' => $room->getKey()]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $roomId = $this->input('room_id') ?? $this->routeValue('room');
        $mealPlan = $this->route('mealPlan');
        $mealPlanId = is_object($mealPlan) ? $mealPlan->getKey() : $mealPlan;

        return [
            'room_id' => [...$this->requiredForCreate(), 'integer', 'exists:rooms,id'],
            'meal_plan_type' => [...$this->requiredForCreate(), 'string', Rule::enum(MealPlanType::class), Rule::unique('room_meal_plans', 'meal_plan_type')->where('room_id', $roomId)->ignore($mealPlanId)],
            'base_price' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9000000000000000'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
