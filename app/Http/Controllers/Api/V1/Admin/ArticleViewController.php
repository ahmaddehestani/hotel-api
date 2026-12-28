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
            throw \Illuminate\Validation\ValidationException::withMessages(['to' => 'تاریخ پایان نباید پیش از تاریخ شروع باشد.']);
        }
        $query = ArticleDailyView::query()->where('article_id', $article->id);
        if (isset($filters['from'])) $query->whereDate('date', '>=', $filters['from']);
        if (isset($filters['to'])) $query->whereDate('date', '<=', $filters['to']);
        $period = $filters['group_by'] ?? 'day';
        $format = ['day' => 'Y-m-d', 'month' => 'Y-m', 'year' => 'Y'][$period];
        $groups = [];
        $periodViews = 0;
        foreach ($query->orderBy('date')->cursor(['date', 'views']) as $row) {
            $key = $row->date->format($format);
            $groups[$key] = ($groups[$key] ?? 0) + $row->views;
            $periodViews += $row->views;
        }
        $aggregated = [];
        foreach ($groups as $date => $views) {
            $aggregated[] = ['date' => (string) $date, 'views' => $views];
        }
        return $this->successResponse([
            'total_views' => (int) ArticleDailyView::query()->where('article_id', $article->id)->sum('views'),
            'period_views' => $periodViews,
            'aggregated_views' => $aggregated, 'period' => $period,
            'date_range' => ['from' => $filters['from'] ?? null, 'to' => $filters['to'] ?? null],
        ], 'بازدیدهای مقاله با موفقیت دریافت شدند.');
    }
}
