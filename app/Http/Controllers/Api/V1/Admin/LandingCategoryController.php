<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\LandingCategoryRequest;
use App\Http\Requests\PublicPaginationRequest;
use App\Http\Resources\LandingCategoryResource;
use App\Models\LandingCategory;
use Illuminate\Http\JsonResponse;

class LandingCategoryController extends ApiBaseController
{
    public function index(PublicPaginationRequest $request): JsonResponse
    {
        $categories = LandingCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(LandingCategoryResource::collection($categories), 'دسته‌بندی‌های لندینگ با موفقیت دریافت شدند.');
    }

    public function store(LandingCategoryRequest $request): JsonResponse
    {
        $category = LandingCategory::query()->create($request->validated());

        return $this->successResponse(LandingCategoryResource::make($category->refresh()), 'دسته‌بندی لندینگ با موفقیت ایجاد شد.', 201);
    }

    public function show(LandingCategory $landingCategory): JsonResponse
    {
        return $this->successResponse(LandingCategoryResource::make($landingCategory), 'دسته‌بندی لندینگ با موفقیت دریافت شد.');
    }

    public function update(LandingCategoryRequest $request, LandingCategory $landingCategory): JsonResponse
    {
        $landingCategory->update($request->validated());

        return $this->successResponse(LandingCategoryResource::make($landingCategory->refresh()), 'دسته‌بندی لندینگ با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(LandingCategory $landingCategory): JsonResponse
    {
        if ($landingCategory->landings()->exists()) {
            return $this->errorResponse('دسته‌بندی لندینگ در حال استفاده است و قابل حذف نیست.', 409);
        }

        $landingCategory->delete();

        return $this->successResponse([], 'دسته‌بندی لندینگ با موفقیت حذف شد.');
    }
}
