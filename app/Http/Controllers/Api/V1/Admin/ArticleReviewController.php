<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminArticleReviewIndexRequest;
use App\Http\Requests\UpdateArticleReviewRequest;
use App\Http\Resources\AdminArticleReviewResource;
use App\Models\Article;
use App\Models\ArticleReview;
use Illuminate\Http\JsonResponse;

class ArticleReviewController extends ApiBaseController
{
    public function all(AdminArticleReviewIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        return $this->paginatedResponse(AdminArticleReviewResource::collection($this->filteredQuery($filters)->with('article:id,title,slug')->paginate($filters['per_page'] ?? 20)), 'Article reviews retrieved successfully.');
    }

    public function index(AdminArticleReviewIndexRequest $request, Article $article): JsonResponse
    {
        $filters = $request->validated();
        $query = $this->filteredQuery($filters)->where('article_id', $article->getKey());
        return $this->paginatedResponse(AdminArticleReviewResource::collection($query->with('article:id,title,slug')->paginate($filters['per_page'] ?? 20)), 'Article reviews retrieved successfully.');
    }

    public function show(ArticleReview $review): JsonResponse
    {
        return $this->successResponse(AdminArticleReviewResource::make($review->load('article:id,title,slug')), 'Article review retrieved successfully.');
    }

    public function update(UpdateArticleReviewRequest $request, ArticleReview $review): JsonResponse
    {
        return $this->save($request, $review);
    }

    public function updateForArticle(UpdateArticleReviewRequest $request, Article $article, ArticleReview $review): JsonResponse
    {
        return $this->save($request, $article->reviews()->whereKey($review->getKey())->firstOrFail());
    }

    public function destroy(ArticleReview $review): JsonResponse
    {
        $review->delete();
        return $this->successResponse([], 'Article review deleted successfully.');
    }

    private function save(UpdateArticleReviewRequest $request, ArticleReview $review): JsonResponse
    {
        $data = $request->validated();
        if (array_key_exists('manager_reply', $data)) $data['manager_replied_at'] = filled($data['manager_reply']) ? now() : null;
        $review->update($data);
        return $this->successResponse(AdminArticleReviewResource::make($review->refresh()), 'Article review updated successfully.');
    }

    private function filteredQuery(array $filters): \Illuminate\Database\Eloquent\Builder
    {
        $query = ArticleReview::query()->orderByDesc('created_at')->orderByDesc('id');
        foreach (['article_id', 'status', 'rating', 'mobile'] as $field) {
            if (isset($filters[$field])) $query->where($field, $filters[$field]);
        }
        if (isset($filters['date_from'])) $query->whereDate('created_at', '>=', $filters['date_from']);
        if (isset($filters['date_to'])) $query->whereDate('created_at', '<=', $filters['date_to']);
        if (isset($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(fn ($search) => $search->where('author_name', 'like', $term)->orWhere('mobile', 'like', $term)->orWhere('body', 'like', $term));
        }
        return $query;
    }
}
