<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomDailyChildPrice extends Model
{
    protected $fillable = ['room_daily_price_id', 'age_range_id', 'min_age', 'max_age', 'price'];

    protected $casts = ['min_age' => 'integer', 'max_age' => 'integer', 'price' => 'integer'];

    public function dailyPrice(): BelongsTo
    {
        return $this->belongsTo(RoomDailyPrice::class, 'room_daily_price_id');
    }

    public function ageRange(): BelongsTo
    {
        return $this->belongsTo(HotelChildAgeRange::class, 'age_range_id');
    }
}
