<?php

namespace App\Models;

use App\Services\AttractionContentSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Attraction extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    use \App\Models\Concerns\HasSeoMetadata;

    public function seoOwnerType(): string
    {
        return 'attraction';
    }

    protected $fillable = ['attraction_category_id', 'city_id', 'name', 'slug', 'excerpt', 'content', 'address', 'is_active', 'published_at'];
    protected $casts = ['is_active' => 'boolean', 'published_at' => 'immutable_datetime'];

    protected static function booted(): void
    {
        static::saving(function (self $attraction): void {
            if (! $attraction->exists || $attraction->isDirty('content')) {
                $attraction->content = app(AttractionContentSanitizer::class)->sanitize((string) ($attraction->content ?? ''));
            }
        });
    }

    public function category(): BelongsTo { return $this->belongsTo(AttractionCategory::class, 'attraction_category_id'); }
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
    public function slugHistory(): HasMany { return $this->hasMany(AttractionSlugHistory::class); }
    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class)->withPivot(['distance_meters', 'sort_order'])->orderByPivot('sort_order')->orderBy('hotels.id');
    }
    public function featuredImageMedia(): MorphOne { return $this->media()->one()->where('collection_name', 'featured_image'); }
    public function galleryMedia(): MorphMany { return $this->media()->where('collection_name', 'gallery')->orderBy('order_column')->orderBy('id'); }
    public function registerMediaCollections(): void
    {
        $images = ['image/jpeg', 'image/png', 'image/webp'];
        $this->addMediaCollection('featured_image')->singleFile()->acceptsMimeTypes($images);
        $this->addMediaCollection('gallery')->acceptsMimeTypes($images);
    }
    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNotNull('published_at')->where('published_at', '<=', now())
            ->whereHas('category', fn (Builder $category) => $category->where('is_active', true))
            ->whereHas('city.province');
    }
}
