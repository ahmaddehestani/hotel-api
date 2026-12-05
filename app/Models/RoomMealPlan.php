<?php

namespace App\Models;

use App\Enums\MealPlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomMealPlan extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'name', 'description', 'meal_plan_type', 'is_active', 'sort_order'];

    protected $casts = ['meal_plan_type' => MealPlanType::class, 'is_active' => 'boolean', 'sort_order' => 'integer'];

    public function getMealPlanLabelAttribute(): string { return $this->meal_plan_type->label(); }

    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
}
