<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AmenityRequest;
use App\Http\Requests\PublicAmenityIndexRequest;
use App\Http\Resources\AmenityResource;
use App\Models\Amenity;
use Illuminate\Http\JsonResponse;

class AmenityController extends ApiBaseController
{
    public function index(PublicAmenityIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Amenity::query()->with(['category', 'imageMedia'])->orderBy('name');

        if (isset($filters['category_id'])) {
            $query->where('amenity_category_id', $filters['category_id']);
        }

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        $amenities = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(AmenityResource::collection($amenities), 'امکانات با موفقیت دریافت شدند.');
    }

    public function store(AmenityRequest $request): JsonResponse
    {
        $amenity = Amenity::query()->create($request->validated())->load(['category', 'imageMedia']);

        return $this->successResponse(AmenityResource::make($amenity), 'امکان با موفقیت ایجاد شد.', 201);
    }

    public function show(Amenity $amenity): JsonResponse
    {
        return $this->successResponse(AmenityResource::make($amenity->load(['category', 'imageMedia'])), 'امکان با موفقیت دریافت شد.');
    }

    public function update(AmenityRequest $request, Amenity $amenity): JsonResponse
    {
        $amenity->update($request->validated());

        return $this->successResponse(AmenityResource::make($amenity->refresh()->load(['category', 'imageMedia'])), 'امکان با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Amenity $amenity): JsonResponse
    {
        $amenity->delete();

        return $this->successResponse([], 'امکان با موفقیت حذف شد.');
    }
}
