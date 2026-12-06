<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomDailyPrice extends Model
{
    protected $fillable = ['room_meal_plan_id', 'date', 'original_price', 'final_price', 'extra_person_price'];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'original_price' => 'integer',
        'final_price' => 'integer',
        'extra_person_price' => 'integer',
    ];

    public function mealPlan(): BelongsTo
    {
        return $this->belongsTo(RoomMealPlan::class, 'room_meal_plan_id');
    }

    public function childPrices(): HasMany
    {
        return $this->hasMany(RoomDailyChildPrice::class);
    }
}
