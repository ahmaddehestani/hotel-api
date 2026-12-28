<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\RoomMealPlanRequest;
use App\Http\Resources\AdminRoomMealPlanResource;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomMealPlan;
use App\Services\RoomManagementService;
use Illuminate\Http\JsonResponse;

class RoomMealPlanController extends ApiBaseController
{
    private function scopedRoom(Hotel $hotel, Room $room): Room { return $hotel->rooms()->whereKey($room->getKey())->firstOrFail(); }

    public function index(Hotel $hotel, Room $room): JsonResponse
    {
        $plans = $this->scopedRoom($hotel, $room)->mealPlans()->orderBy('sort_order')->orderBy('id')->paginate(20);
        return $this->paginatedResponse(AdminRoomMealPlanResource::collection($plans), 'وعده‌های غذایی با موفقیت دریافت شدند.');
    }

    public function store(RoomMealPlanRequest $request, Hotel $hotel, Room $room, RoomManagementService $service): JsonResponse
    {
        return $this->successResponse(AdminRoomMealPlanResource::make($service->createMealPlan($this->scopedRoom($hotel, $room), $request->validated())), 'وعده غذایی با موفقیت ایجاد شد.', 201);
    }

    public function show(Hotel $hotel, Room $room, RoomMealPlan $mealPlan): JsonResponse
    {
        $plan = $this->scopedRoom($hotel, $room)->mealPlans()->whereKey($mealPlan->getKey())->firstOrFail();
        return $this->successResponse(AdminRoomMealPlanResource::make($plan), 'وعده غذایی با موفقیت دریافت شد.');
    }

    public function update(RoomMealPlanRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan, RoomManagementService $service): JsonResponse
    {
        return $this->successResponse(AdminRoomMealPlanResource::make($service->updateMealPlan($this->scopedRoom($hotel, $room), $mealPlan, $request->validated())), 'وعده غذایی با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Hotel $hotel, Room $room, RoomMealPlan $mealPlan, RoomManagementService $service): JsonResponse
    {
        $service->deleteMealPlan($this->scopedRoom($hotel, $room), $mealPlan);
        return $this->successResponse([], 'وعده غذایی با موفقیت حذف شد.');
    }
}
