<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\RoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Hotel;
use App\Models\Room;
use App\Services\RoomManagementService;
use Illuminate\Http\JsonResponse;

class HotelRoomController extends ApiBaseController
{
    public function index(Hotel $hotel): JsonResponse
    {
        $rooms = $hotel->rooms()->with(['featuredImageMedia', 'mealPlans' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])->orderBy('sort_order')->orderBy('id')->paginate(20);
        return $this->paginatedResponse(RoomResource::collection($rooms), 'Rooms retrieved successfully.');
    }

    public function store(RoomRequest $request, Hotel $hotel, RoomManagementService $service): JsonResponse
    {
        return $this->successResponse(RoomResource::make($service->createRoom($hotel, $request->validated())), 'Room created successfully.', 201);
    }

    public function show(Hotel $hotel, Room $room): JsonResponse
    {
        $room = $hotel->rooms()->whereKey($room->getKey())->with(['featuredImageMedia', 'mealPlans' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])->firstOrFail();
        return $this->successResponse(RoomResource::make($room), 'Room retrieved successfully.');
    }

    public function update(RoomRequest $request, Hotel $hotel, Room $room, RoomManagementService $service): JsonResponse
    {
        return $this->successResponse(RoomResource::make($service->updateRoom($hotel, $room, $request->validated())), 'Room updated successfully.');
    }

    public function destroy(Hotel $hotel, Room $room, RoomManagementService $service): JsonResponse
    {
        $service->deleteRoom($hotel, $room);
        return $this->successResponse([], 'Room deleted successfully.');
    }
}
