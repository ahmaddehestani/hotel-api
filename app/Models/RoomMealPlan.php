<?php

namespace App\Models;

use App\Enums\MealPlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomMealPlan extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'name', 'description', 'meal_plan_type', 'base_price', 'is_active', 'sort_order', 'first_priced_at'];

    protected $casts = ['meal_plan_type' => MealPlanType::class, 'base_price' => 'integer', 'first_priced_at' => 'immutable_datetime', 'is_active' => 'boolean', 'sort_order' => 'integer'];

    public function getMealPlanLabelAttribute(): string { return $this->meal_plan_type->label(); }

    public function room(): BelongsTo { return $this->belongsTo(Room::class); }

    public function dailyPrices(): HasMany { return $this->hasMany(RoomDailyPrice::class); }
}
