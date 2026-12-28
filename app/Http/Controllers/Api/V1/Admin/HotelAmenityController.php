<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Resources\AmenityResource;
use App\Models\Amenity;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelAmenityController extends ApiBaseController
{
    public function attachHotel(Hotel $hotel, Amenity $amenity): JsonResponse
    {
        $hotel->amenities()->syncWithoutDetaching([$amenity->getKey()]);
        return $this->successResponse(AmenityResource::make($amenity->load(['category', 'imageMedia'])), 'امکان با موفقیت به هتل اختصاص یافت.');
    }

    public function detachHotel(Hotel $hotel, Amenity $amenity): JsonResponse
    {
        $hotel->amenities()->detach($amenity->getKey());
        return $this->successResponse([], 'امکان با موفقیت از هتل جدا شد.');
    }

}
