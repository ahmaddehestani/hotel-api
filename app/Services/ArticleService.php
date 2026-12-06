<?php

namespace App\Services;

use App\Models\Article;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class ArticleService
{
    public function create(array $data): Article
    {
        return Article::query()->create($this->normalizePublicationTime($data));
    }

    public function update(Article $article, array $data): Article
    {
        return DB::transaction(function () use ($article, $data): Article {
            $article = Article::query()->lockForUpdate()->findOrFail($article->getKey());
            $data = $this->normalizePublicationTime($data);

            if (isset($data['slug']) && $data['slug'] !== $article->slug) {
                $article->slugHistory()->firstOrCreate(['slug' => $article->slug]);
            }

            $article->update($data);

            return $article->refresh();
        }, 3);
    }

    public function replaceHotels(Article $article, array $hotelIds): Article
    {
        return $this->replaceRelation($article, 'hotels', $hotelIds);
    }

    public function replaceLandings(Article $article, array $landingIds): Article
    {
        return $this->replaceRelation($article, 'landings', $landingIds);
    }

    private function replaceRelation(Article $article, string $relation, array $ids): Article
    {
        return DB::transaction(function () use ($article, $relation, $ids): Article {
            $article = Article::query()->lockForUpdate()->findOrFail($article->getKey());
            $sync = [];
            foreach (array_values($ids) as $order => $id) {
                $sync[(int) $id] = ['sort_order' => $order];
            }
            $article->{$relation}()->sync($sync);

            return $article->refresh();
        }, 3);
    }

    private function normalizePublicationTime(array $data): array
    {
        if (array_key_exists('published_at', $data) && $data['published_at'] !== null) {
            $data['published_at'] = CarbonImmutable::parse($data['published_at'])->utc();
        }

        return $data;
    }
}
