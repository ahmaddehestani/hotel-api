<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AttractionCategoryRequest;
use App\Http\Resources\AdminAttractionCategoryResource;
use App\Models\AttractionCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AttractionCategoryController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        $items = AttractionCategory::query()->orderBy('sort_order')->orderBy('id')->paginate(20);
        return $this->paginatedResponse(AdminAttractionCategoryResource::collection($items), 'دسته‌بندی‌های جاذبه با موفقیت دریافت شدند.');
    }
    public function store(AttractionCategoryRequest $request): JsonResponse
    {
        $item = AttractionCategory::query()->create($request->validated())->refresh();
        return $this->successResponse(AdminAttractionCategoryResource::make($item), 'دسته‌بندی جاذبه با موفقیت ایجاد شد.', 201);
    }
    public function show(AttractionCategory $attractionCategory): JsonResponse
    {
        return $this->successResponse(AdminAttractionCategoryResource::make($attractionCategory), 'دسته‌بندی جاذبه با موفقیت دریافت شد.');
    }
    public function update(AttractionCategoryRequest $request, AttractionCategory $attractionCategory): JsonResponse
    {
        $attractionCategory->update($request->validated());
        return $this->successResponse(AdminAttractionCategoryResource::make($attractionCategory->refresh()), 'دسته‌بندی جاذبه با موفقیت به‌روزرسانی شد.');
    }
    public function destroy(AttractionCategory $attractionCategory): JsonResponse
    {
        if ($attractionCategory->attractions()->exists()) return $this->errorResponse('دسته‌بندی جاذبه در حال استفاده قابل حذف نیست.', 409);
        DB::transaction(fn () => $attractionCategory->delete(), 3);
        return $this->successResponse([], 'دسته‌بندی جاذبه با موفقیت حذف شد.');
    }
}
