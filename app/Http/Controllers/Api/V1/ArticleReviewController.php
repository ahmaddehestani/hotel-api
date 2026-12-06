<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ReviewStatus;
use App\Http\Requests\ArticleReviewIndexRequest;
use App\Http\Requests\StoreArticleReviewRequest;
use App\Http\Resources\ArticleReviewResource;
use App\Models\Article;
use App\Services\ReviewSubmissionService;
use Illuminate\Http\JsonResponse;

class ArticleReviewController extends ApiBaseController
{
    public function index(ArticleReviewIndexRequest $request, Article $article): JsonResponse
    {
        abort_unless(Article::query()->publiclyAvailable()->whereKey($article->getKey())->exists(), 404);
        $filters = $request->validated();
        $query = $article->reviews()->where('status', ReviewStatus::Approved->value);
        if (isset($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }
        match ($filters['sort'] ?? 'newest') {
            'rating_asc' => $query->orderBy('rating')->orderByDesc('created_at')->orderByDesc('id'),
            'rating_desc' => $query->orderByDesc('rating')->orderByDesc('created_at')->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        return $this->paginatedResponse(ArticleReviewResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Article reviews retrieved successfully.');
    }

    public function store(StoreArticleReviewRequest $request, Article $article, ReviewSubmissionService $submissions): JsonResponse
    {
        abort_unless(Article::query()->publiclyAvailable()->whereKey($article->getKey())->exists(), 404);
        $data = $request->validated();
        $review = $submissions->submitWithGuards('article', (int) $article->getKey(), $data['mobile'], (string) $request->ip(), function () use ($article, $data) {
            return $article->reviews()->create($data + ['status' => ReviewStatus::Pending]);
        });

        return $this->successResponse(ArticleReviewResource::make($review), 'Article review submitted for moderation.', 201);
    }
}
