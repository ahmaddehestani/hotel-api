<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'name' => $this->name, 'description' => $this->description,
            'base_capacity' => $this->base_capacity, 'extra_capacity' => $this->extra_capacity,
            'bed_count' => $this->bed_count, 'is_active' => $this->is_active, 'sort_order' => $this->sort_order,
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'meal_plans' => RoomMealPlanResource::collection($this->whenLoaded('mealPlans')),
        ];
    }
}
