<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\AdminProvinceResource;
use App\Models\Province;
use App\Http\Requests\PublicIndexRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProvinceController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Province::query()->with('featuredImageMedia')->orderBy('sort_order')->orderBy('name');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminProvinceResource::collection($query->paginate($filters['per_page'] ?? 20)), 'استان‌ها با موفقیت دریافت شدند.');
    }

    public function store(ProvinceRequest $request): JsonResponse
    {
        $province = app(\App\Services\SlugReservationService::class)->create('province', Province::class, $request->validated());
        $province->load('featuredImageMedia');

        return $this->successResponse(AdminProvinceResource::make($province), 'استان با موفقیت ایجاد شد.', 201);
    }

    public function show(Province $province): JsonResponse
    {
        return $this->successResponse(AdminProvinceResource::make($province->load('featuredImageMedia')), 'استان با موفقیت دریافت شد.');
    }

    public function update(ProvinceRequest $request, Province $province): JsonResponse
    {
        app(\App\Services\GeoHotelSlugService::class)->update($province, $request->validated(), 'province');
        return $this->successResponse(AdminProvinceResource::make($province->refresh()->load('featuredImageMedia')), 'استان با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Province $province): JsonResponse
    {
        if ($province->cities()->exists()) return $this->errorResponse('استان در حال استفاده است و قابل حذف نیست.', 409);
        DB::transaction(fn () => $province->delete());
        return $this->successResponse([], 'استان با موفقیت حذف شد.');
    }
}
