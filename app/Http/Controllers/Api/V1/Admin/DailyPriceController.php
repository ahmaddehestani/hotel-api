<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\BulkPriceRequest;
use App\Http\Requests\DailyPriceRequest;
use App\Http\Requests\PriceCalendarRequest;
use App\Http\Resources\RoomDailyPriceResource;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomMealPlan;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;

class DailyPriceController extends ApiBaseController
{
    public function index(PriceCalendarRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, PricingService $service): JsonResponse
    {
        $plan = $this->scopedPlan($hotel, $room, $mealPlan);
        $dates = $service->dateRange($request->validated('from'), $request->validated('to'), 366);
        $prices = $service->calendar($plan, $dates[0], end($dates));
        return $this->successResponse(['room_meal_plan_id' => $plan->id, 'currency' => 'TOMAN', 'prices' => $prices], 'قیمت‌های روزانه با موفقیت دریافت شدند.');
    }

    public function update(DailyPriceRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, string $date, PricingService $service): JsonResponse
    {
        $rate = $service->saveDay($hotel, $room, $this->scopedPlan($hotel, $room, $mealPlan), $date, $request->validated());
        return $this->successResponse(RoomDailyPriceResource::make($rate), 'قیمت روزانه با موفقیت ذخیره شد.');
    }

    public function bulkUpdate(BulkPriceRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, PricingService $service): JsonResponse
    {
        $count = $service->bulkUpsert($hotel, $room, $this->scopedPlan($hotel, $room, $mealPlan), $request->validated());
        return $this->successResponse(['updated_days' => $count], 'قیمت‌های روزانه با موفقیت ذخیره شدند.');
    }

    public function destroy(DailyPriceRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, string $date, PricingService $service): JsonResponse
    {
        $deleted = $service->deleteDay($hotel, $room, $this->scopedPlan($hotel, $room, $mealPlan), $date);
        return $this->successResponse(['deleted' => $deleted], 'قیمت روزانه با موفقیت حذف شد.');
    }

    public function bulkDestroy(BulkPriceRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, PricingService $service): JsonResponse
    {
        $count = $service->bulkDelete($hotel, $room, $this->scopedPlan($hotel, $room, $mealPlan), $request->validated());
        return $this->successResponse(['deleted_days' => $count], 'قیمت‌های روزانه با موفقیت حذف شدند.');
    }

    private function scopedPlan(Hotel $hotel, Room $room, RoomMealPlan $plan): RoomMealPlan
    {
        return $hotel->rooms()->whereKey($room->getKey())->firstOrFail()->mealPlans()->whereKey($plan->getKey())->firstOrFail();
    }
}
