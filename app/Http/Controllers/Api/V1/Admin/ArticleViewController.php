<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Models\Article;
use App\Models\ArticleDailyView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleViewController extends ApiBaseController
{
    public function show(Request $request, Article $article): JsonResponse
    {
        $filters = $request->validate([
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'date_format:Y-m-d'],
            'group_by' => ['sometimes', 'in:day,month,year'],
        ]);
        if (isset($filters['from'], $filters['to']) && $filters['to'] < $filters['from']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['to' => 'The end date must not precede the start date.']);
        }
        $query = ArticleDailyView::query()->where('article_id', $article->id);
        if (isset($filters['from'])) $query->whereDate('date', '>=', $filters['from']);
        if (isset($filters['to'])) $query->whereDate('date', '<=', $filters['to']);
        $period = $filters['group_by'] ?? 'day';
        $format = ['day' => 'Y-m-d', 'month' => 'Y-m', 'year' => 'Y'][$period];
        $rows = $query->orderBy('date')->get(['date', 'views']);
        $groups = $rows->groupBy(fn ($row) => $row->date->format($format))
            ->map(fn ($items, $date) => ['date' => (string) $date, 'views' => $items->sum('views')])->values();
        return $this->successResponse([
            'total_views' => (int) ArticleDailyView::query()->where('article_id', $article->id)->sum('views'),
            'period_views' => (int) $rows->sum('views'),
            'aggregated_views' => $groups, 'period' => $period,
            'date_range' => ['from' => $filters['from'] ?? null, 'to' => $filters['to'] ?? null],
        ], 'Article views retrieved.');
    }
}
