<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FaqScope;
use App\Http\Requests\PublicArticleIndexRequest;
use App\Http\Resources\ArticleListResource;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleContentSanitizer;
use App\Services\FaqService;
use Illuminate\Http\JsonResponse;

class ArticleController extends ApiBaseController
{
    public function index(PublicArticleIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Article::query()->publiclyAvailable()
            ->with(['category', 'author:id,name', 'featuredImageMedia'])
            ->withAvg('approvedReviews', 'rating')->withCount('approvedReviews')
            ->orderByDesc('published_at')->orderByDesc('id');

        if (isset($filters['category_id'])) {
            $query->where('article_category_id', $filters['category_id']);
        }
        if (isset($filters['q'])) {
            $query->where(fn ($search) => $search->where('title', 'like', '%'.$filters['q'].'%')
                ->orWhere('excerpt', 'like', '%'.$filters['q'].'%'));
        }
        foreach (['title', 'excerpt'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, 'like', '%'.$filters[$field].'%');
            }
        }

        return $this->paginatedResponse(ArticleListResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Articles retrieved successfully.');
    }

    public function show(Article $article, FaqService $faqs, ArticleContentSanitizer $sanitizer): JsonResponse
    {
        abort_unless(Article::query()->publiclyAvailable()->whereKey($article->getKey())->exists(), 404);
        $article->load([
            'seoMetadata.ogImage',
            'category', 'author:id,name', 'featuredImageMedia', 'contentMedia',
            'hotels' => fn ($query) => $query->where('is_active', true)->where('is_published', true)
                ->with(['city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])
                ->withAvg('approvedReviews', 'rating'),
            'landings' => fn ($query) => $query->publiclyAvailable()->with('featuredImageMedia'),
        ])->loadCount('approvedReviews')->loadAvg('approvedReviews', 'rating');
        $article->setRelation('faqEntries', $faqs->publicItems(FaqScope::Article, (int) $article->getKey()));
        $article->content = $sanitizer->sanitize($article, (string) $article->content);

        return $this->successResponse(ArticleResource::make($article), 'Article retrieved successfully.');
    }
}
