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

        return $this->paginatedResponse(LandingCategoryResource::collection($categories), 'Landing categories retrieved successfully.');
    }

    public function store(LandingCategoryRequest $request): JsonResponse
    {
        $category = LandingCategory::query()->create($request->validated());

        return $this->successResponse(LandingCategoryResource::make($category->refresh()), 'Landing category created successfully.', 201);
    }

    public function show(LandingCategory $landingCategory): JsonResponse
    {
        return $this->successResponse(LandingCategoryResource::make($landingCategory), 'Landing category retrieved successfully.');
    }

    public function update(LandingCategoryRequest $request, LandingCategory $landingCategory): JsonResponse
    {
        $landingCategory->update($request->validated());

        return $this->successResponse(LandingCategoryResource::make($landingCategory->refresh()), 'Landing category updated successfully.');
    }

    public function destroy(LandingCategory $landingCategory): JsonResponse
    {
        if ($landingCategory->landings()->exists()) {
            return $this->errorResponse('Landing category is in use and cannot be deleted.', 409);
        }

        $landingCategory->delete();

        return $this->successResponse([], 'Landing category deleted successfully.');
    }
}
