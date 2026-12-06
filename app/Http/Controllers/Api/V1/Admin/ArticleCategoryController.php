<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminArticleCategoryIndexRequest;
use App\Http\Requests\ArticleCategoryRequest;
use App\Http\Resources\ArticleCategoryResource;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\JsonResponse;

class ArticleCategoryController extends ApiBaseController
{
    public function index(AdminArticleCategoryIndexRequest $request): JsonResponse
    {
        $items = ArticleCategory::query()->orderBy('sort_order')->orderBy('id')->paginate($request->validated('per_page') ?? 20);
        return $this->paginatedResponse(ArticleCategoryResource::collection($items), 'Article categories retrieved successfully.');
    }

    public function store(ArticleCategoryRequest $request): JsonResponse
    {
        $category = ArticleCategory::query()->create($request->validated());
        return $this->successResponse(ArticleCategoryResource::make($category), 'Article category created successfully.', 201);
    }

    public function show(ArticleCategory $articleCategory): JsonResponse
    {
        return $this->successResponse(ArticleCategoryResource::make($articleCategory), 'Article category retrieved successfully.');
    }

    public function update(ArticleCategoryRequest $request, ArticleCategory $articleCategory): JsonResponse
    {
        $articleCategory->update($request->validated());
        return $this->successResponse(ArticleCategoryResource::make($articleCategory->refresh()), 'Article category updated successfully.');
    }

    public function destroy(ArticleCategory $articleCategory): JsonResponse
    {
        if (Article::query()->where('article_category_id', $articleCategory->getKey())->exists()) {
            return $this->errorResponse('A category containing articles cannot be deleted.', 409);
        }
        $articleCategory->delete();
        return $this->successResponse([], 'Article category deleted successfully.');
    }
}
