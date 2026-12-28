<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminAttractionTypeIndexRequest;
use App\Http\Requests\AttractionTypeRequest;
use App\Http\Resources\AdminAttractionTypeResource;
use App\Models\AttractionType;
use App\Services\AttractionService;
use Illuminate\Http\JsonResponse;

class AttractionTypeController extends ApiBaseController
{
    public function index(AdminAttractionTypeIndexRequest $request, AttractionService $service): JsonResponse
    {
        $filters = $request->validated();
        return $this->paginatedResponse(AdminAttractionTypeResource::collection($service->types($filters)->paginate($filters['per_page'] ?? 20)), 'انواع جاذبه با موفقیت دریافت شدند.');
    }

    public function store(AttractionTypeRequest $request): JsonResponse
    {
        return $this->successResponse(AdminAttractionTypeResource::make(AttractionType::query()->create($request->validated())), 'نوع جاذبه با موفقیت ایجاد شد.', 201);
    }

    public function show(AttractionType $attractionType): JsonResponse
    {
        return $this->successResponse(AdminAttractionTypeResource::make($attractionType), 'نوع جاذبه با موفقیت دریافت شد.');
    }

    public function update(AttractionTypeRequest $request, AttractionType $attractionType): JsonResponse
    {
        $attractionType->update($request->validated());
        return $this->successResponse(AdminAttractionTypeResource::make($attractionType->refresh()), 'نوع جاذبه با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(AttractionType $attractionType): JsonResponse
    {
        if ($attractionType->attractions()->exists()) return $this->errorResponse('نوع جاذبه در حال استفاده است و قابل حذف نیست.', 409);
        $attractionType->delete();
        return $this->successResponse([], 'نوع جاذبه با موفقیت حذف شد.');
    }
}
