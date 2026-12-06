<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PriceCalendarRequest;
use App\Http\Requests\PriceQuoteRequest;
use App\Models\RoomMealPlan;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;

class PricingController extends ApiBaseController
{
    public function calendar(PriceCalendarRequest $request, RoomMealPlan $mealPlan, PricingService $service): JsonResponse
    {
        $plan = $this->publicPlan($mealPlan);
        $service->dateRange($request->validated('from'), $request->validated('to'), 366);
        $prices = $service->calendar($plan, $request->validated('from'), $request->validated('to'));
        return $this->successResponse(['room_meal_plan_id' => $plan->id, 'currency' => 'TOMAN', 'prices' => $prices], 'Price calendar retrieved successfully.');
    }

    public function quote(PriceQuoteRequest $request, RoomMealPlan $mealPlan, PricingService $service): JsonResponse
    {
        $plan = $this->publicPlan($mealPlan);
        return $this->successResponse($service->quote($plan, $request->validated('check_in'), $request->validated('check_out')), 'Price quote retrieved successfully.');
    }

    private function publicPlan(RoomMealPlan $plan): RoomMealPlan
    {
        return RoomMealPlan::query()->whereKey($plan->getKey())->where('is_active', true)
            ->whereHas('room', fn ($query) => $query->where('is_active', true)->whereHas('hotel', fn ($hotel) => $hotel->where('is_active', true)->where('is_published', true)))
            ->firstOrFail();
    }
}
