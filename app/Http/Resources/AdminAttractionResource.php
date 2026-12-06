<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminAttractionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id, 'attraction_category_id' => $this->attraction_category_id, 'city_id' => $this->city_id,
            'name' => $this->name, 'slug' => $this->slug, 'excerpt' => $this->excerpt, 'content' => $this->content,
            'address' => $this->address, 'is_active' => (bool) $this->is_active, 'published_at' => $this->published_at?->toIso8601String(),
            'category' => AttractionCategoryResource::make($this->whenLoaded('category')),
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'gallery' => MediaResource::collection($this->whenLoaded('galleryMedia')),
            'hotels' => AttractionHotelResource::collection($this->whenLoaded('hotels')),
            'created_at' => $this->created_at?->toIso8601String(), 'updated_at' => $this->updated_at?->toIso8601String(),
        ];
        if ($this->relationLoaded('slugHistory')) $data['previous_slugs'] = $this->slugHistory->pluck('slug')->values();
        return $data;
    }
}
