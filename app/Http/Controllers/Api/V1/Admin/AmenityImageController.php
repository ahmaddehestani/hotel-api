<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\PromoImageUploadRequest;
use App\Http\Resources\MediaResource;
use App\Models\Amenity;
use App\Services\PromoMediaService;
use Illuminate\Http\JsonResponse;

class AmenityImageController extends ApiBaseController
{
    public function store(PromoImageUploadRequest $request, Amenity $amenity, PromoMediaService $media): JsonResponse
    {
        return $this->successResponse(MediaResource::make($media->replace($amenity, 'amenity_image', $request->file('file'))), 'Amenity image uploaded successfully.', 201);
    }

    public function destroy(Amenity $amenity, PromoMediaService $media): JsonResponse
    {
        $media->delete($amenity, 'amenity_image');
        return $this->successResponse([], 'Amenity image deleted successfully.');
    }
}
