<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\HotelTypeRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\AdminHotelTypeResource;
use App\Models\HotelType;
use Illuminate\Http\JsonResponse;

class HotelTypeController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = HotelType::query()->orderBy('sort_order')->orderBy('name');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminHotelTypeResource::collection($query->paginate($filters['per_page'] ?? 20)), 'انواع هتل با موفقیت دریافت شدند.');
    }

    public function store(HotelTypeRequest $request): JsonResponse
    {
        return $this->successResponse(AdminHotelTypeResource::make(HotelType::query()->create($request->validated())), 'نوع هتل با موفقیت ایجاد شد.', 201);
    }

    public function show(HotelType $hotelType): JsonResponse
    {
        return $this->successResponse(AdminHotelTypeResource::make($hotelType), 'نوع هتل با موفقیت دریافت شد.');
    }

    public function update(HotelTypeRequest $request, HotelType $hotelType): JsonResponse
    {
        $hotelType->update($request->validated());
        return $this->successResponse(AdminHotelTypeResource::make($hotelType->refresh()), 'نوع هتل با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(HotelType $hotelType): JsonResponse
    {
        if ($hotelType->hotels()->exists()) return $this->errorResponse('نوع هتل در حال استفاده است؛ به جای حذف، آن را غیرفعال کنید.', 409);
        $hotelType->delete();
        return $this->successResponse([], 'نوع هتل با موفقیت حذف شد.');
    }
}
