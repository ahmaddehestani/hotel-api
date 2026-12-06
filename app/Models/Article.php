<?php

namespace App\Models;

use App\Enums\FaqScope;
use App\Enums\ReviewStatus;
use App\Models\Concerns\HasFaqs;
use App\Services\ArticleContentSanitizer;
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

class Article extends Model implements HasMedia
{
    use HasFactory, HasFaqs, InteractsWithMedia;

    use \App\Models\Concerns\HasSeoMetadata;

    public function seoOwnerType(): string
    {
        return 'article';
    }

    protected $fillable = [
        'article_category_id', 'author_id', 'title', 'slug', 'excerpt', 'content',
        'is_active', 'published_at', 'is_featured_homepage', 'homepage_sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'immutable_datetime',
        'is_featured_homepage' => 'boolean',
        'homepage_sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $article): void {
            if ($article->isDirty('content')) {
                $article->content = app(ArticleContentSanitizer::class)->sanitize($article, (string) $article->content);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'article_hotel')
            ->withPivot('sort_order')->orderByPivot('sort_order')->orderBy('hotels.id');
    }

    public function landings(): BelongsToMany
    {
        return $this->belongsToMany(Landing::class, 'article_landing')
            ->withPivot('sort_order')->orderByPivot('sort_order')->orderBy('landings.id');
    }

    public function slugHistory(): HasMany
    {
        return $this->hasMany(ArticleSlugHistory::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ArticleReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', ReviewStatus::Approved->value);
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function contentMedia(): MorphMany
    {
        return $this->media()->where('collection_name', 'content')->orderBy('order_column')->orderBy('id');
    }

    public function registerMediaCollections(): void
    {
        $images = ['image/jpeg', 'image/png', 'image/webp'];
        $this->addMediaCollection('featured_image')->singleFile()->acceptsMimeTypes($images);
        $this->addMediaCollection('content')->acceptsMimeTypes([...$images, 'image/gif']);
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')->where('published_at', '<=', now())
            ->whereHas('category', fn (Builder $category) => $category->where('is_active', true));
    }

    public function scopeFeaturedForHomepage(Builder $query): Builder
    {
        return $query->publiclyAvailable()->where('is_featured_homepage', true)
            ->orderBy('homepage_sort_order')->orderBy('id');
    }

    public function getAverageRatingAttribute(): ?float
    {
        $average = $this->approvedReviews()->avg('rating');

        return $average === null ? null : round((float) $average, 2);
    }
}
