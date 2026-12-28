<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\ChildAgeRangeRequest;
use App\Http\Requests\ChildAgeRangeIndexRequest;
use App\Http\Resources\HotelChildAgeRangeResource;
use App\Models\Hotel;
use App\Models\HotelChildAgeRange;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;

class ChildAgeRangeController extends ApiBaseController
{
    public function index(ChildAgeRangeIndexRequest $request, Hotel $hotel): JsonResponse
    {
        return $this->paginatedResponse(HotelChildAgeRangeResource::collection($hotel->childAgeRanges()->paginate($request->validated('per_page', 20))), 'بازه‌های سنی کودک با موفقیت دریافت شدند.');
    }

    public function store(ChildAgeRangeRequest $request, Hotel $hotel, PricingService $service): JsonResponse
    {
        $range = $service->createAgeRange($hotel, $request->validated());
        return $this->successResponse(HotelChildAgeRangeResource::make($range), 'بازه سنی کودک با موفقیت ایجاد شد.', 201);
    }

    public function show(Hotel $hotel, HotelChildAgeRange $ageRange): JsonResponse
    {
        $range = $hotel->childAgeRanges()->whereKey($ageRange->getKey())->firstOrFail();
        return $this->successResponse(HotelChildAgeRangeResource::make($range), 'بازه سنی کودک با موفقیت دریافت شد.');
    }

    public function update(ChildAgeRangeRequest $request, Hotel $hotel, HotelChildAgeRange $ageRange, PricingService $service): JsonResponse
    {
        return $this->successResponse(HotelChildAgeRangeResource::make($service->updateAgeRange($hotel, $ageRange, $request->validated())), 'بازه سنی کودک با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Hotel $hotel, HotelChildAgeRange $ageRange, PricingService $service): JsonResponse
    {
        $service->deleteAgeRange($hotel, $ageRange);
        return $this->successResponse([], 'بازه سنی کودک با موفقیت حذف شد.');
    }
}
