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
        return $this->paginatedResponse(ArticleCategoryResource::collection($items), 'دسته‌بندی‌های مقاله با موفقیت دریافت شدند.');
    }

    public function store(ArticleCategoryRequest $request): JsonResponse
    {
        $category = ArticleCategory::query()->create($request->validated());
        return $this->successResponse(ArticleCategoryResource::make($category), 'دسته‌بندی مقاله با موفقیت ایجاد شد.', 201);
    }

    public function show(ArticleCategory $articleCategory): JsonResponse
    {
        return $this->successResponse(ArticleCategoryResource::make($articleCategory), 'دسته‌بندی مقاله با موفقیت دریافت شد.');
    }

    public function update(ArticleCategoryRequest $request, ArticleCategory $articleCategory): JsonResponse
    {
        $articleCategory->update($request->validated());
        return $this->successResponse(ArticleCategoryResource::make($articleCategory->refresh()), 'دسته‌بندی مقاله با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(ArticleCategory $articleCategory): JsonResponse
    {
        if (Article::query()->where('article_category_id', $articleCategory->getKey())->exists()) {
            return $this->errorResponse('دسته‌بندی دارای مقاله قابل حذف نیست.', 409);
        }
        $articleCategory->delete();
        return $this->successResponse([], 'دسته‌بندی مقاله با موفقیت حذف شد.');
    }
}
