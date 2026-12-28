<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\MealPlanType;
use App\Http\Controllers\Api\V1\ApiBaseController;
use Illuminate\Http\JsonResponse;

class MealPlanTypeController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        return $this->successResponse(MealPlanType::options(), 'انواع وعده‌های غذایی با موفقیت دریافت شدند.');
    }
}
