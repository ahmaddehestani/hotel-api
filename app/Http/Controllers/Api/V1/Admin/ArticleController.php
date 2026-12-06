<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\FaqScope;
use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminArticleIndexRequest;
use App\Http\Requests\ArticleContentMediaRequest;
use App\Http\Requests\ArticleFeaturedImageRequest;
use App\Http\Requests\ArticleHotelReplaceRequest;
use App\Http\Requests\ArticleLandingReplaceRequest;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\AdminArticleResource;
use App\Http\Resources\MediaResource;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Rules\ValidMediaUpload;
use App\Services\ArticleService;
use App\Services\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleController extends ApiBaseController
{
    public function index(AdminArticleIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Article::query()->with(['category', 'author:id,name', 'featuredImageMedia'])->orderBy('title')->orderBy('id');
        if (isset($filters['q'])) {
            $query->where(fn ($search) => $search->where('title', 'like', '%'.$filters['q'].'%')->orWhere('excerpt', 'like', '%'.$filters['q'].'%'));
        }
        if (isset($filters['article_category_id'])) $query->where('article_category_id', $filters['article_category_id']);
        if (array_key_exists('is_active', $filters)) $query->where('is_active', (bool) $filters['is_active']);
        if (array_key_exists('is_published', $filters)) $filters['is_published'] ? $query->whereNotNull('published_at') : $query->whereNull('published_at');
        if (array_key_exists('is_featured_homepage', $filters)) $query->where('is_featured_homepage', (bool) $filters['is_featured_homepage']);
        return $this->paginatedResponse(AdminArticleResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Articles retrieved successfully.');
    }

    public function store(ArticleRequest $request, ArticleService $articles, FaqService $faqs): JsonResponse
    {
        $data = $request->validated();
        $data['author_id'] ??= $request->user()->getKey();
        $article = $articles->create($data);
        return $this->successResponse(AdminArticleResource::make($this->loadManageRelations($article, $faqs)), 'Article created successfully.', 201);
    }

    public function show(Article $article, FaqService $faqs): JsonResponse
    {
        return $this->successResponse(AdminArticleResource::make($this->loadManageRelations($article, $faqs)), 'Article retrieved successfully.');
    }

    public function update(ArticleRequest $request, Article $article, ArticleService $articles, FaqService $faqs): JsonResponse
    {
        $article = $articles->update($article, $request->validated());
        return $this->successResponse(AdminArticleResource::make($this->loadManageRelations($article, $faqs)), 'Article updated successfully.');
    }

    public function destroy(Article $article): JsonResponse
    {
        DB::transaction(fn () => $article->delete(), 3);
        return $this->successResponse([], 'Article deleted successfully.');
    }

    public function replaceHotels(ArticleHotelReplaceRequest $request, Article $article, ArticleService $articles, FaqService $faqs): JsonResponse
    {
        $article = $articles->replaceHotels($article, $request->validated('hotel_ids'));
        return $this->successResponse(AdminArticleResource::make($this->loadManageRelations($article, $faqs)), 'Article hotels replaced successfully.');
    }

    public function replaceLandings(ArticleLandingReplaceRequest $request, Article $article, ArticleService $articles, FaqService $faqs): JsonResponse
    {
        $article = $articles->replaceLandings($article, $request->validated('landing_ids'));
        return $this->successResponse(AdminArticleResource::make($this->loadManageRelations($article, $faqs)), 'Article landings replaced successfully.');
    }

    public function storeFeaturedImage(ArticleFeaturedImageRequest $request, Article $article): JsonResponse
    {
        $details = ValidMediaUpload::inspect($request->file('file'));
        abort_if($details === null, 422, 'The uploaded image is invalid.');
        $media = $article->addMediaFromRequest('file')->usingFileName(Str::uuid().'.'.$details['extension'])->toMediaCollection('featured_image', 'public');
        return $this->successResponse(MediaResource::make($media), 'Article featured image uploaded successfully.', 201);
    }

    public function deleteFeaturedImage(Article $article): JsonResponse
    {
        $article->clearMediaCollection('featured_image');
        return $this->successResponse([], 'Article featured image deleted successfully.');
    }

    public function storeContentMedia(ArticleContentMediaRequest $request, Article $article): JsonResponse
    {
        $details = ValidMediaUpload::inspect($request->file('file'), true);
        abort_if($details === null, 422, 'The uploaded image or GIF is invalid.');
        $media = $article->addMediaFromRequest('file')->usingFileName(Str::uuid().'.'.$details['extension'])->toMediaCollection('content', 'public');
        return $this->successResponse(MediaResource::make($media), 'Article content media uploaded successfully.', 201);
    }

    public function deleteContentMedia(Article $article, int $media): JsonResponse
    {
        $owned = $article->contentMedia()->whereKey($media)->firstOrFail();
        $owned->delete();
        return $this->successResponse([], 'Article content media deleted successfully.');
    }

    private function loadManageRelations(Article $article, FaqService $faqs): Article
    {
        $article->load([
            'category', 'author:id,name', 'featuredImageMedia', 'contentMedia',
            'hotels' => fn ($query) => $query->with(['city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])->withAvg('approvedReviews', 'rating'),
            'landings' => fn ($query) => $query->with('featuredImageMedia'), 'slugHistory' => fn ($query) => $query->orderBy('id'),
        ]);
        $items = $faqs->administrativeItems(FaqScope::Article, (int) $article->getKey());
        $article->setRelation('faqBankItems', $items['bank_items']);
        $article->setRelation('customFaqItems', $items['custom_items']);
        return $article;
    }
}
