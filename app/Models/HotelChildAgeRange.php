<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelChildAgeRange extends Model
{
    protected $fillable = ['hotel_id', 'min_age', 'max_age'];

    protected $casts = ['min_age' => 'integer', 'max_age' => 'integer'];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
