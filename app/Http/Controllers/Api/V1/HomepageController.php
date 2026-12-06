<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\FaqService;
use App\Services\HomepageService;
use App\Services\HotelPriceQuery;
use App\Services\PublicSeoService;
use Illuminate\Http\JsonResponse;

class HomepageController extends ApiBaseController
{
    public function show(HomepageService $homepage, HotelPriceQuery $prices, FaqService $faqs, PublicSeoService $seo): JsonResponse
    {
        $data = $homepage->response($prices, $faqs, $seo);
        foreach ($data as $key => $value) {
            if ($value instanceof \Illuminate\Http\Resources\Json\AnonymousResourceCollection) {
                $data[$key] = $value->resolve(request());
            }
        }
        return $this->successResponse($data, 'Homepage retrieved successfully.');
    }
}
