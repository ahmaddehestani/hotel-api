<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\RoomResource;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomController extends ApiBaseController
{
    public function show(Room $room): JsonResponse
    {
        $room = Room::query()->whereKey($room->getKey())->where('is_active', true)
            ->whereHas('hotel', fn ($q) => $q->where('is_active', true)->where('is_published', true))
            ->whereHas('mealPlans', fn ($q) => $q->where('is_active', true))
            ->with(['featuredImageMedia', 'mealPlans' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
            ->firstOrFail();
        return $this->successResponse(RoomResource::make($room), 'Room retrieved successfully.');
    }
}
