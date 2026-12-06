<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminPromoIndexRequest;
use App\Http\Requests\BannerRequest;
use App\Http\Resources\AdminBannerResource;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;

class BannerController extends ApiBaseController
{
    public function index(AdminPromoIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Banner::query()->with('imageMedia')->orderBy('sort_order')->orderBy('id');
        if (isset($filters['placement'])) $query->where('placement', $filters['placement']);
        if (array_key_exists('is_active', $filters)) $query->where('is_active', (bool) $filters['is_active']);
        if (isset($filters['q'])) $query->where('title', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminBannerResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Banners retrieved successfully.');
    }

    public function store(BannerRequest $request): JsonResponse
    {
        $banner = Banner::query()->create($request->validated())->refresh()->load('imageMedia');
        return $this->successResponse(AdminBannerResource::make($banner), 'Banner created successfully.', 201);
    }

    public function show(Banner $banner): JsonResponse
    {
        return $this->successResponse(AdminBannerResource::make($banner->load('imageMedia')), 'Banner retrieved successfully.');
    }

    public function update(BannerRequest $request, Banner $banner): JsonResponse
    {
        $banner = app(\App\Services\PromoScheduleService::class)->update($banner, $request->validated());
        return $this->successResponse(AdminBannerResource::make($banner->load('imageMedia')), 'Banner updated successfully.');
    }

    public function destroy(Banner $banner): JsonResponse
    {
        $banner->delete();
        return $this->successResponse([], 'Banner deleted successfully.');
    }
}
