<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class HotelPriceQuery
{
    public function eligiblePlans(array $filters): Builder
    {
        return DB::table('room_meal_plans as mp')->join('rooms as r', 'r.id', '=', 'mp.room_id')
            ->whereColumn('r.hotel_id', 'hotels.id')->where('r.is_active', true)->where('mp.is_active', true)
            ->when(isset($filters['meal_plan']), fn (Builder $query) => $query->where('mp.meal_plan_type', $filters['meal_plan']));
    }

    public function basePrice(array $filters, bool $applyRange): Builder
    {
        $query = $this->eligiblePlans($filters)->whereNotNull('mp.base_price')->select('mp.base_price')->orderBy('mp.base_price')->limit(1);
        if ($applyRange && isset($filters['min_price'])) $query->where('mp.base_price', '>=', $filters['min_price']);
        if ($applyRange && isset($filters['max_price'])) $query->where('mp.base_price', '<=', $filters['max_price']);
        return $query;
    }

    public function basePricePlan(array $filters, bool $applyRange): Builder
    {
        $query = $this->eligiblePlans($filters)
            ->select('mp.id')
            ->orderByRaw('CASE WHEN mp.base_price IS NULL THEN 1 ELSE 0 END')
            ->orderBy('mp.base_price')
            ->orderByDesc('mp.sort_order')
            ->orderBy('mp.id')
            ->limit(1);
        if ($applyRange && isset($filters['min_price'])) {
            $query->where(function (Builder $priceQuery) use ($filters): void {
                $priceQuery->whereNull('mp.base_price')->orWhere('mp.base_price', '>=', $filters['min_price']);
            });
        }
        if ($applyRange && isset($filters['max_price'])) {
            $query->where(function (Builder $priceQuery) use ($filters): void {
                $priceQuery->whereNull('mp.base_price')->orWhere('mp.base_price', '<=', $filters['max_price']);
            });
        }

        return $query;
    }

    public function hasBasePrice(array $filters): Builder
    {
        return $this->eligiblePlans($filters)->whereNotNull('mp.base_price')->selectRaw('1')->limit(1);
    }

    public function stayPrice(array $filters, int $nights, bool $applyRange, string $selection = 'average'): Builder
    {
        $query = DB::table('room_daily_prices as dp')
            ->join('room_meal_plans as mp', 'mp.id', '=', 'dp.room_meal_plan_id')
            ->join('rooms as r', 'r.id', '=', 'mp.room_id')
            ->whereColumn('r.hotel_id', 'hotels.id')->where('r.is_active', true)->where('mp.is_active', true)
            ->where('dp.date', '>=', $filters['check_in'])->where('dp.date', '<', $filters['check_out'])
            ->when(isset($filters['meal_plan']), fn (Builder $q) => $q->where('mp.meal_plan_type', $filters['meal_plan']))
            ->groupBy('mp.id')->havingRaw('COUNT(DISTINCT dp.date) = ?', [$nights]);

        // Compare the unrounded average without relying on floating-point AVG
        // precision: every selected plan has exactly $nights rows.
        if ($applyRange && isset($filters['min_price'])) $query->havingRaw('SUM(dp.final_price) >= ? * ?', [$filters['min_price'], $nights]);
        if ($applyRange && isset($filters['max_price'])) $query->havingRaw('SUM(dp.final_price) <= ? * ?', [$filters['max_price'], $nights]);

        // All candidate plans have the same number of nights, so sum order is
        // equivalent to average order and remains exact for integer Toman.
        $query->orderByRaw('SUM(dp.final_price) ASC')->orderBy('mp.id');
        return match ($selection) {
            'plan' => $query->select('mp.id')->limit(1),
            'total' => $query->selectRaw('SUM(dp.final_price)')->limit(1),
            default => $query->selectRaw('AVG(dp.final_price)')->limit(1),
        };
    }

    public function hasCompleteStay(array $filters, int $nights): Builder
    {
        return $this->stayPrice($filters, $nights, false)->selectRaw('1');
    }
}
