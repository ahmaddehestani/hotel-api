<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LandingHotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $rating = $this->approved_reviews_avg_rating;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'star_rating' => $this->star_rating,
            'short_description' => $this->short_description,
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'average_rating' => $rating === null ? null : round((float) $rating, 2),
            'sort_order' => $this->whenPivotLoaded('landing_hotel', fn () => (int) $this->pivot->sort_order),
        ];
    }
}
