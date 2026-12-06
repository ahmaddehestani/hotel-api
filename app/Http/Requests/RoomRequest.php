<?php

namespace App\Http\Requests;

use App\Enums\MealPlanType;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Validation\Rule;

class RoomRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $hotel = $this->route('hotel');
        if ($hotel instanceof Hotel) $this->merge(['hotel_id' => $hotel->getKey()]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $hotel = $this->route('hotel');
        $hotelId = $hotel instanceof Hotel ? $hotel->getKey() : $hotel;
        $room = $this->route('room');
        $roomId = $room instanceof Room ? $room->getKey() : $room;

        return [
            'hotel_id' => [...$this->requiredForCreate(), 'integer', 'exists:hotels,id'],
            'name' => [...$this->requiredForCreate(), 'string', 'max:150', Rule::unique('rooms', 'name')->where('hotel_id', $hotelId)->ignore($roomId)],
            'description' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'base_capacity' => [...$this->requiredForCreate(), 'integer', 'min:1', 'max:65535'],
            'extra_capacity' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'bed_count' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
            'meal_plans' => $this->isMethod('POST') ? ['required', 'array', 'min:1', 'max:20'] : ['prohibited'],
            'meal_plans.*.meal_plan_type' => ['required', 'string', Rule::enum(MealPlanType::class), 'distinct:strict'],
            'meal_plans.*.base_price' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9000000000000000'],
            'meal_plans.*.is_active' => ['sometimes', 'boolean'],
            'meal_plans.*.sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
