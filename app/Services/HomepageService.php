<?php

namespace App\Services;

use App\Http\Resources\PublicBannerResource;
use App\Models\Banner;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HomepageService
{
    /** Public homepage banners, using the same display rules as the banner API. */
    public function banners(int $limit = 20): AnonymousResourceCollection
    {
        $banners = Banner::query()->withinDisplayWindow()
            ->where('placement', 'homepage')
            ->whereHas('imageMedia', fn ($query) => $query->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp']))
            ->with('imageMedia')->orderBy('sort_order')->orderBy('id')
            ->limit(max(1, min($limit, 100)))->get();

        return PublicBannerResource::collection($banners);
    }
    public function featuredCities(int $limit = 10): AnonymousResourceCollection
    {
        $cities = \App\Models\City::query()->where('is_featured_homepage', true)
            ->with(['province.featuredImageMedia', 'featuredImageMedia'])
            ->orderBy('homepage_sort_order')->orderBy('id')->limit(max(1, min($limit, 100)))->get();

        return \App\Http\Resources\CityResource::collection($cities);
    }

    public function articles(bool $featured = false, int $limit = 10): AnonymousResourceCollection
    {
        $query = \App\Models\Article::query()->publiclyAvailable()
            ->with(['category', 'author:id,name', 'featuredImageMedia'])
            ->withAvg('approvedReviews', 'rating')->withCount('approvedReviews');
        if ($featured) {
            $query->where('is_featured_homepage', true)->orderBy('homepage_sort_order')->orderBy('id');
        } else {
            $query->orderByDesc('published_at')->orderByDesc('id');
        }

        return \App\Http\Resources\ArticleListResource::collection($query->limit(max(1, min($limit, 100)))->get());
    }

    public function featuredHotels(HotelPriceQuery $prices, int $limit = 10): AnonymousResourceCollection
    {
        $hotels = \App\Models\Hotel::query()->where('is_active', true)->where('is_published', true)->where('is_hunt', true)
            ->with(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType' => fn ($query) => $query->where('is_active', true), 'featuredImageMedia'])
            ->withAvg('approvedReviews', 'rating')->withCount('approvedReviews')
            ->selectSub($prices->basePrice([], false), 'display_price_raw')
            ->selectSub($prices->basePricePlan([], false), 'display_room_meal_plan_id')
            ->orderBy('sort_order')->orderBy('name')->orderBy('id')->limit(max(1, min($limit, 100)))->get();
        foreach ($hotels as $hotel) $hotel->setAttribute('price_basis', 'base_price');

        return \App\Http\Resources\HotelListResource::collection($hotels);
    }
}
