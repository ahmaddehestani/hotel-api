<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PublicFaqResource;
use App\Services\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqController extends ApiBaseController
{
    public function site(Request $request, FaqService $faqs): JsonResponse
    {
        return $this->successResponse(PublicFaqResource::collection($faqs->publicSiteItems())->resolve($request), 'سؤالات متداول با موفقیت دریافت شدند.');
    }
}
