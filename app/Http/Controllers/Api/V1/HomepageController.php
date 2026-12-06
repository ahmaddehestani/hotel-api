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
        return $this->successResponse($homepage->response($prices, $faqs, $seo), 'Homepage retrieved successfully.');
    }
}
