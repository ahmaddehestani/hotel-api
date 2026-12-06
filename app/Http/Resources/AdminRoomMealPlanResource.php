<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminRoomMealPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'meal_plan_type' => $this->meal_plan_type->value, 'meal_plan_label' => $this->meal_plan_type->label(), 'base_price' => $this->base_price, 'is_active' => $this->is_active, 'sort_order' => $this->sort_order];
    }
}
