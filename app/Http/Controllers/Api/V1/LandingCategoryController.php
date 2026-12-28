<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\LandingCategoryResource;
use App\Models\LandingCategory;
use Illuminate\Http\JsonResponse;

class LandingCategoryController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        $categories = LandingCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return $this->successResponse(LandingCategoryResource::collection($categories), 'دسته‌بندی‌های لندینگ با موفقیت دریافت شدند.');
    }
}
