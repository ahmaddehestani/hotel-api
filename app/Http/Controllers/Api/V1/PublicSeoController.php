<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\PublicSeoService;
use Illuminate\Http\JsonResponse;

class PublicSeoController extends ApiBaseController
{
    public function staticPage(string $key, PublicSeoService $service): JsonResponse
    {
        return $this->successResponse($service->staticPage($key), 'سئو با موفقیت دریافت شد.');
    }
}
