<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LandingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $seo = $this->resource->relationLoaded('seoMetadata') ? app(\App\Services\PublicSeoService::class)->entity($this->resource) : null;

        return [
            'seo' => $this->when($seo !== null, $seo),
            'structured_data' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->schema($this->resource, $seo)),
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'category' => LandingCategoryResource::make($this->whenLoaded('category')),
            'hotels' => LandingHotelResource::collection($this->whenLoaded('hotels')),
            'faqs' => PublicFaqResource::collection($this->whenLoaded('faqEntries')),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
