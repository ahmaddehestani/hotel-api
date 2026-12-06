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
}
