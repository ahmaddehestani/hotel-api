<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'author_name',
        'mobile',
        'email',
        'rating',
        'body',
        'status',
        'is_approved',
        'manager_reply',
        'manager_replied_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'status' => ReviewStatus::class,
        'manager_replied_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $review): void {
            if ($review->status === null) {
                $review->status = $review->is_approved ? ReviewStatus::Approved : ReviewStatus::Pending;
            }
            $review->is_approved = $review->status === ReviewStatus::Approved;
        });
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
