<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\AutocompleteRequest;
use App\Http\Resources\AutocompleteCityResource;
use App\Http\Resources\AutocompleteHotelResource;
use App\Services\AutocompleteService;
use Illuminate\Http\JsonResponse;

class AutocompleteController extends ApiBaseController
{
    public function index(AutocompleteRequest $request, AutocompleteService $autocomplete): JsonResponse
    {
        $results = $autocomplete->search($request->validated('q'));
        return $this->successResponse([
            'cities' => AutocompleteCityResource::collection($results['cities'])->resolve($request),
            'hotels' => AutocompleteHotelResource::collection($results['hotels'])->resolve($request),
        ], 'پیشنهادهای جست‌وجو با موفقیت دریافت شد.');
    }
}
