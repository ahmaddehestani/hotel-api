<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $averageRating = $this->approved_reviews_avg_rating;
        $introMedia = $this->resource->relationLoaded('introMedia') ? $this->introMedia : null;
        $video = $introMedia?->firstWhere('collection_name', 'intro_video');
        $poster = $video === null ? null : $introMedia->firstWhere('collection_name', 'intro_video_poster');

        $seo = $this->resource->relationLoaded('seoMetadata') ? app(\App\Services\PublicSeoService::class)->entity($this->resource) : null;

        return [
            'seo' => $this->when($seo !== null, $seo),
            'structured_data' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->schema($this->resource, $seo)),
            'breadcrumbs' => $this->when($seo !== null, fn () => app(\App\Services\PublicSeoService::class)->breadcrumbs($this->resource, $seo)),
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'food_menu' => $this->food_menu,
            'full_name' => $this->full_name,
            'short_description' => $this->short_description,
            'star_rating' => $this->star_rating,
            'address' => $this->address,
            'latitude' => $this->latitude === null ? null : (float) $this->latitude,
            'longitude' => $this->longitude === null ? null : (float) $this->longitude,
            'year_built' => $this->year_built,
            'year_renovated' => $this->year_renovated,
            'floor_count' => $this->floor_count,
            'total_rooms' => $this->total_rooms,
            'check_in_time' => $this->check_in_time ? substr((string) $this->check_in_time, 0, 5) : null,
            'check_out_time' => $this->check_out_time ? substr((string) $this->check_out_time, 0, 5) : null,
            'is_hunt' => (bool) $this->is_hunt,
            'average_rating' => $averageRating === null ? null : round((float) $averageRating, 2),
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'hotel_type' => HotelTypeResource::make($this->whenLoaded('hotelType')),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'intro_video' => $this->when($introMedia !== null, fn () => $video === null ? null : MediaResource::make($video)),
            'intro_video_poster' => $poster === null ? null : MediaResource::make($poster),
            'street' => StreetResource::make($this->whenLoaded('street')),
            'amenities' => AmenityResource::collection($this->whenLoaded('amenities')),
            'rooms' => $this->whenLoaded('rooms', fn () => RoomOptionResource::collection($this->rooms->flatMap(fn ($room) => $room->mealPlans->map(fn ($plan) => ['room' => $room, 'meal_plan' => $plan])))),
            'gallery' => GalleryMediaResource::collection($this->whenLoaded('galleryMedia')),
            'nearby_attractions' => HotelAttractionResource::collection($this->whenLoaded('attractions')),
            'policies' => HotelPolicyResource::collection($this->whenLoaded('policies')),
            'faqs' => PublicFaqResource::collection($this->whenLoaded('faqEntries')),
        ];
    }
}
