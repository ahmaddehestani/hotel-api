<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\PromoImageUploadRequest;
use App\Http\Requests\UpdateSiteSettingsRequest;
use App\Http\Resources\SiteSettingResource;
use App\Services\PromoMediaService;
use App\Services\SiteSettingsService;
use Illuminate\Http\JsonResponse;

class SiteSettingsController extends ApiBaseController
{
    public function show(SiteSettingsService $settings): JsonResponse
    {
        return $this->successResponse(SiteSettingResource::make($settings->read()), 'Site settings retrieved.');
    }

    public function update(UpdateSiteSettingsRequest $request, SiteSettingsService $settings): JsonResponse
    {
        return $this->successResponse(SiteSettingResource::make($settings->update($request->validated())), 'Site settings updated.');
    }

    public function upload(PromoImageUploadRequest $request, string $collection, SiteSettingsService $settings, PromoMediaService $media): JsonResponse
    {
        abort_unless(in_array($collection, ['logo', 'favicon'], true), 404);
        try { $media->replace($settings->owner(), $collection, $request->file('file')); }
        finally { $settings->forget(); }
        return $this->successResponse(SiteSettingResource::make($settings->read()), 'Image uploaded.', 201);
    }

    public function delete(string $collection, SiteSettingsService $settings, PromoMediaService $media): JsonResponse
    {
        abort_unless(in_array($collection, ['logo', 'favicon'], true), 404);
        try { $media->delete($settings->owner(), $collection); }
        finally { $settings->forget(); }
        return $this->successResponse([], 'Image deleted.');
    }
}
