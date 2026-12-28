<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\SiteSettingResource;
use App\Services\SiteSettingsService;
use Illuminate\Http\JsonResponse;

class SiteSettingsController extends ApiBaseController
{
    public function show(SiteSettingsService $settings): JsonResponse
    {
        return $this->successResponse(SiteSettingResource::make($settings->read()), 'تنظیمات سایت با موفقیت دریافت شدند.');
    }
}
