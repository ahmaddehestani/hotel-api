<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttractionHotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'name' => $this->name, 'slug' => $this->slug,
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'distance_meters' => $this->whenPivotLoaded('attraction_hotel', fn () => (int) $this->pivot->distance_meters),
            'sort_order' => $this->whenPivotLoaded('attraction_hotel', fn () => (int) $this->pivot->sort_order),
        ];
    }
}
