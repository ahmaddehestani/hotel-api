<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\SeoMetadataRequest;
use App\Http\Resources\AdminSeoMetadataResource;
use App\Services\SeoMetadataService;
use Illuminate\Http\JsonResponse;

class SeoMetadataController extends ApiBaseController
{
    public function show(string $type, string $key, SeoMetadataService $service): JsonResponse
    {
        return $this->successResponse(AdminSeoMetadataResource::make($service->read($type, $key)), 'فراداده سئو با موفقیت دریافت شد.');
    }

    public function update(SeoMetadataRequest $request, string $type, string $key, SeoMetadataService $service): JsonResponse
    {
        return $this->successResponse(AdminSeoMetadataResource::make($service->save($type, $key, $request->validated())), 'فراداده سئو با موفقیت به‌روزرسانی شد.');
    }

    public function uploadStaticImage(\App\Http\Requests\SeoOgImageRequest $request, string $key, SeoMetadataService $service): JsonResponse
    {
        $service->replaceStaticImage($key, $request->file('file'));
        return $this->successResponse(AdminSeoMetadataResource::make($service->read('static_page', $key)), 'تصویر سئو با موفقیت به‌روزرسانی شد.');
    }

    public function deleteStaticImage(string $key, SeoMetadataService $service): JsonResponse
    {
        $service->deleteStaticImage($key);
        return $this->successResponse(AdminSeoMetadataResource::make($service->read('static_page', $key)), 'تصویر سئو با موفقیت حذف شد.');
    }

    public function destroy(string $type, string $key, SeoMetadataService $service): JsonResponse
    {
        $service->delete($type, $key);
        return $this->successResponse([], 'فراداده سئو با موفقیت حذف شد.');
    }
}
