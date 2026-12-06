<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\CityRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\AdminCityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CityController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $query = City::query()->with(['province.featuredImageMedia', 'featuredImageMedia'])->orderBy('name');

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $cities = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(AdminCityResource::collection($cities), 'Cities retrieved successfully.');
    }

    public function store(CityRequest $request): JsonResponse
    {
        $city = app(\App\Services\SlugReservationService::class)->create('city', City::class, $request->validated());
        $city->load('province.featuredImageMedia', 'featuredImageMedia');

        return $this->successResponse(AdminCityResource::make($city), 'City created successfully.', 201);
    }

    public function show(City $city): JsonResponse
    {
        return $this->successResponse(AdminCityResource::make($city->load('province.featuredImageMedia', 'featuredImageMedia')), 'City retrieved successfully.');
    }

    public function update(CityRequest $request, City $city): JsonResponse
    {
        $data = $request->validated();
        if (isset($data['province_id']) && (int) $data['province_id'] !== (int) $city->province_id && $city->hotels()->exists()) {
            return $this->errorResponse('A city with hotels cannot be moved to another province.', 409);
        }
        app(\App\Services\GeoHotelSlugService::class)->update($city, $data, 'city');

        return $this->successResponse(AdminCityResource::make($city->refresh()->load('province.featuredImageMedia', 'featuredImageMedia')), 'City updated successfully.');
    }

    public function destroy(City $city): JsonResponse
    {
        if ($city->streets()->exists() || $city->hotels()->exists()) {
            return $this->errorResponse('City is in use and cannot be deleted.', 409);
        }

        DB::transaction(fn () => $city->delete());

        return $this->successResponse([], 'City deleted successfully.');
    }
}
