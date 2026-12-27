<?php

namespace App\Models;

use App\Models\Concerns\HasFaqs;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Hotel extends Model implements HasMedia
{
    use HasFactory, HasFaqs, InteractsWithMedia;

    use \App\Models\Concerns\HasSeoMetadata;

    public function seoOwnerType(): string
    {
        return 'hotel';
    }

    protected $fillable = [
        'city_id',
        'hotel_type_id',
        'street_id',
        'name',
        'full_name',
        'slug',
        'description',
        'food_menu',
        'short_description',
        'star_rating',
        'address',
        'latitude',
        'longitude',
        'year_built',
        'year_renovated',
        'floor_count',
        'total_rooms',
        'check_in_time',
        'check_out_time',
        'sort_order',
        'is_hunt',
        'is_active',
        'is_published',
    ];

    protected $attributes = [
        'latitude' => null,
        'longitude' => null,
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_hunt' => 'boolean',
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'star_rating' => 'integer',
        'year_built' => 'integer',
        'year_renovated' => 'integer',
        'floor_count' => 'integer',
        'total_rooms' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Hotel $hotel): void {
            // The existing slug service reloads and locks the hotel before updating.
            // Recheck the pair on that current model in case a concurrent request cleared it.
            if ($hotel->isDirty(['latitude', 'longitude']) && (($hotel->latitude === null) !== ($hotel->longitude === null))) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    $hotel->latitude === null ? 'latitude' : 'longitude' => 'Latitude and longitude must both be provided or both be null.',
                ]);
            }
        });
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function hotelType(): BelongsTo
    {
        return $this->belongsTo(HotelType::class);
    }

    public function street(): BelongsTo
    {
        return $this->belongsTo(Street::class);
    }

    public function attractions(): BelongsToMany
    {
        return $this->belongsToMany(Attraction::class)
            ->withPivot(['distance_meters', 'sort_order'])
            ->orderByPivot('sort_order')
            ->orderBy('attractions.id');
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'amenity_hotel');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function childAgeRanges(): HasMany
    {
        return $this->hasMany(HotelChildAgeRange::class)->orderBy('min_age')->orderBy('id');
    }

    public function galleryMedia(): MorphMany
    {
        return $this->morphMany(GalleryMedia::class, 'model')->whereIn('collection_name', ['hotel-images', 'hotel-videos']);
    }

    public function sharedGalleryMedia(): BelongsToMany
    {
        return $this->belongsToMany(GalleryMedia::class, 'hotel_gallery_media', 'hotel_id', 'media_id')
            ->using(HotelGalleryMedia::class)
            ->withPivot(['gallery_category_id', 'is_active', 'sort_order'])
            ->withTimestamps();
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function introVideoMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'intro_video');
    }

    public function introVideoPosterMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'intro_video_poster')->orderByDesc('id');
    }

    // Fetch both collections in one query to avoid mixing two committed versions.
    public function introMedia(): MorphMany
    {
        return $this->media()->whereIn('collection_name', ['intro_video', 'intro_video_poster'])->orderByDesc('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
        // Both collections are single-file at the API boundary, with transactional
        // replacement in PromoMediaService rather than Spatie's early file deletion.
        $this->addMediaCollection('intro_video');
        $this->addMediaCollection('intro_video_poster')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function policies(): HasMany
    {
        return $this->hasMany(HotelPolicy::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(HotelReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', \App\Enums\ReviewStatus::Approved->value);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $average = $this->approvedReviews()->avg('rating');

        return $average === null ? null : round((float) $average, 2);
    }
}
