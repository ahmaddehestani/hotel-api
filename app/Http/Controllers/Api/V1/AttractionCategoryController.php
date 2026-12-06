<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\AttractionCategoryResource;
use App\Models\AttractionCategory;
use Illuminate\Http\JsonResponse;

class AttractionCategoryController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        $categories = AttractionCategory::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        return $this->successResponse(AttractionCategoryResource::collection($categories), 'Attraction categories retrieved successfully.');
    }
}
