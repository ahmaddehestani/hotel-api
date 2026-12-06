<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttractionListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'name' => $this->name, 'slug' => $this->slug, 'excerpt' => $this->excerpt,
            'category' => AttractionCategoryResource::make($this->whenLoaded('category')),
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
