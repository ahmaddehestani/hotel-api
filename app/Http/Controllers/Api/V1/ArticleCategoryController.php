<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ArticleCategoryResource;
use App\Models\ArticleCategory;
use Illuminate\Http\JsonResponse;

class ArticleCategoryController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        $categories = ArticleCategory::query()->publiclyAvailable()->orderBy('sort_order')->orderBy('id')->get();
        return $this->successResponse(ArticleCategoryResource::collection($categories), 'Article categories retrieved successfully.');
    }
}
