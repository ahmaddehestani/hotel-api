<?php

namespace App\Http\Resources;

use App\Services\ArticleContentSanitizer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $seo = $this->resource->relationLoaded('seoMetadata') ? app(\App\Services\PublicSeoService::class)->entity($this->resource) : null;

        return [
            'seo' => $this->when($seo !== null, $seo),
            'structured_data' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->schema($this->resource, $seo)),
            'id' => $this->id, 'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt,
            'content' => app(ArticleContentSanitizer::class)->sanitize($this->resource, (string) $this->content),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'author' => ArticleAuthorResource::make($this->whenLoaded('author')),
            'category' => ArticleCategoryResource::make($this->whenLoaded('category')),
            'hotels' => LandingHotelResource::collection($this->whenLoaded('hotels')),
            'landings' => ArticleLandingResource::collection($this->whenLoaded('landings')),
            'faqs' => PublicFaqResource::collection($this->whenLoaded('faqEntries')),
            'average_rating' => $this->approved_reviews_avg_rating === null ? null : round((float) $this->approved_reviews_avg_rating, 2),
            'review_count' => (int) ($this->approved_reviews_count ?? 0),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
