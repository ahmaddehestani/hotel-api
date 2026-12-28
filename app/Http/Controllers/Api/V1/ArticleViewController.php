<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ArticleViewController extends ApiBaseController
{
    public function store(Article $article): JsonResponse
    {
        $date = now(config('app.timezone'))->toDateString();
        DB::transaction(function () use ($article, $date): void {
            $current = Article::query()->publiclyAvailable()->whereKey($article->getKey())->lockForUpdate()->first();
            abort_unless($current, 404);
            DB::table('article_daily_views')->insertOrIgnore(['article_id' => $article->id, 'date' => $date, 'views' => 0]);
            DB::table('article_daily_views')->where('article_id', $article->id)->where('date', $date)->increment('views');
        });
        return $this->successResponse([], 'بازدید با موفقیت ثبت شد.', 201);
    }
}
