<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomOptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $room = $this->resource['room'];
        $mealPlan = $this->resource['meal_plan'];

        return [
            'room_id' => $room->id, 'room_meal_plan_id' => $mealPlan->id,
            'name' => $room->name, 'description' => $room->description,
            'base_capacity' => $room->base_capacity, 'extra_capacity' => $room->extra_capacity,
            'bed_count' => $room->bed_count,
            'meal_plan_type' => $mealPlan->meal_plan_type->value, 'meal_plan_label' => $mealPlan->meal_plan_type->label(),
            'base_price' => $mealPlan->base_price,
            'featured_image' => MediaResource::make($room->featuredImageMedia),
        ];
    }
}
