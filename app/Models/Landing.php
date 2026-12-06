<?php

namespace App\Models;

use App\Models\Concerns\HasFaqs;
use App\Services\LandingContentSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Landing extends Model implements HasMedia
{
    use HasFactory, HasFaqs, InteractsWithMedia;

    use \App\Models\Concerns\HasSeoMetadata;

    public function seoOwnerType(): string
    {
        return 'landing';
    }

    protected $fillable = [
        'landing_category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'is_active',
        'published_at',
        'is_featured_homepage',
        'homepage_sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'immutable_datetime',
        'is_featured_homepage' => 'boolean',
        'homepage_sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Landing $landing): void {
            if ($landing->isDirty('content')) {
                $landing->content = app(LandingContentSanitizer::class)->sanitize((string) $landing->content);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LandingCategory::class, 'landing_category_id');
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'landing_hotel')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order')
            ->orderBy('hotels.id');
    }

    public function slugHistory(): HasMany
    {
        return $this->hasMany(LandingSlugHistory::class);
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereHas('category', fn (Builder $category) => $category->where('is_active', true));
    }

    public function scopeFeaturedForHomepage(Builder $query): Builder
    {
        return $query->publiclyAvailable()
            ->where('is_featured_homepage', true)
            ->orderBy('homepage_sort_order')
            ->orderBy('id');
    }
}
