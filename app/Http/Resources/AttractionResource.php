<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttractionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $seo = $this->resource->relationLoaded('seoMetadata') ? app(\App\Services\PublicSeoService::class)->entity($this->resource) : null;

        return [
            'seo' => $this->when($seo !== null, $seo),
            'structured_data' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->schema($this->resource, $seo)),
            'breadcrumbs' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->breadcrumbs($this->resource, $seo)),
            'id' => $this->id, 'name' => $this->name, 'slug' => $this->slug, 'excerpt' => $this->excerpt,
            'content' => app(\App\Services\AttractionContentSanitizer::class)->sanitize((string) $this->content), 'address' => $this->address,
            'category' => AttractionCategoryResource::make($this->whenLoaded('category')),
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'gallery' => MediaResource::collection($this->whenLoaded('galleryMedia')),
            'related_hotels' => AttractionHotelResource::collection($this->whenLoaded('hotels')),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
