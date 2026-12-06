<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicBannerIndexRequest;
use App\Http\Resources\PublicBannerResource;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;

class BannerController extends ApiBaseController
{
    public function index(PublicBannerIndexRequest $request): JsonResponse
    {
        $query = Banner::query()->withinDisplayWindow()->whereHas('imageMedia', fn ($q) => $q->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp']))
            ->with('imageMedia')->orderBy('sort_order')->orderBy('id');
        if ($request->has('placement')) $query->where('placement', $request->validated('placement'));
        return $this->successResponse(PublicBannerResource::collection($query->get()), 'Banners retrieved successfully.');
    }
}
