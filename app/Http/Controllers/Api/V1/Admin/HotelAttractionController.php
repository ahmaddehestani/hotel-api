<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AttractionHotelReplaceRequest;
use App\Http\Resources\AttractionHotelResource;
use App\Models\Hotel;
use App\Services\AttractionService;
use Illuminate\Http\JsonResponse;

class HotelAttractionController extends ApiBaseController
{
    public function replace(AttractionHotelReplaceRequest $request, Hotel $hotel, AttractionService $service): JsonResponse
    {
        $items = array_map(static fn (array $item): array => ['attraction_id' => (int) $item['attraction_id'], 'distance_meters' => (int) $item['distance_meters']], $request->validated('attractions'));
        $service->replaceHotelAttractions($hotel, $items);
        $hotel->load(['attractions' => fn ($query) => $query->with(['category', 'featuredImageMedia'])]);
        return $this->successResponse(AttractionHotelResource::collection($hotel->attractions), 'جاذبه‌های مرتبط با هتل با موفقیت جایگزین شدند.');
    }
}
