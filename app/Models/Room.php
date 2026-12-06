<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Room extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['hotel_id', 'name', 'description', 'base_capacity', 'extra_capacity', 'bed_count', 'is_active', 'sort_order', 'first_priced_at'];

    protected $casts = [
        'base_capacity' => 'integer', 'extra_capacity' => 'integer', 'bed_count' => 'integer',
        'is_active' => 'boolean', 'sort_order' => 'integer', 'first_priced_at' => 'immutable_datetime',
    ];

    public function hotel(): BelongsTo { return $this->belongsTo(Hotel::class); }

    public function mealPlans(): HasMany { return $this->hasMany(RoomMealPlan::class); }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
    }
}
