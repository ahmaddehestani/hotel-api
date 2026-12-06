<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicAttractionIndexRequest;
use App\Http\Resources\AttractionListResource;
use App\Http\Resources\AttractionResource;
use App\Models\Attraction;
use Illuminate\Http\JsonResponse;

class AttractionController extends ApiBaseController
{
    public function index(PublicAttractionIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Attraction::query()->publiclyAvailable()->with(['category', 'city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])
            ->orderByDesc('published_at')->orderBy('name')->orderBy('id');
        if (isset($filters['category_id'])) $query->where('attraction_category_id', $filters['category_id']);
        if (isset($filters['city_id'])) $query->where('city_id', $filters['city_id']);
        if (isset($filters['province_id'])) $query->whereHas('city', fn ($city) => $city->where('province_id', $filters['province_id']));
        if (isset($filters['q'])) $query->where(fn ($search) => $search->where('name', 'like', '%'.$filters['q'].'%')->orWhere('excerpt', 'like', '%'.$filters['q'].'%'));
        return $this->paginatedResponse(AttractionListResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Attractions retrieved successfully.');
    }

    public function show(Attraction $attraction): JsonResponse
    {
        abort_unless(Attraction::query()->publiclyAvailable()->whereKey($attraction->getKey())->exists(), 404);
        $attraction->load([
            'seoMetadata.ogImage',
            'category', 'city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia', 'galleryMedia',
            'hotels' => fn ($hotels) => $hotels->where('hotels.is_active', true)->where('hotels.is_published', true)
                ->with(['city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])->withAvg('approvedReviews', 'rating'),
        ]);
        return $this->successResponse(AttractionResource::make($attraction), 'Attraction retrieved successfully.');
    }
}
