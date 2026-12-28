<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\PromoImageUploadRequest;
use App\Http\Requests\StoryMediaUploadRequest;
use App\Http\Resources\MediaResource;
use App\Models\Banner;
use App\Models\StoryGroup;
use App\Services\PromoMediaService;
use Illuminate\Http\JsonResponse;

class PromoMediaController extends ApiBaseController
{
    public function storeBanner(PromoImageUploadRequest $request, Banner $banner, PromoMediaService $service): JsonResponse
    {
        return $this->successResponse(MediaResource::make($service->replace($banner, 'banner_image', $request->file('file'))), 'تصویر بنر با موفقیت بارگذاری شد.', 201);
    }

    public function deleteBanner(Banner $banner, PromoMediaService $service): JsonResponse
    {
        $service->delete($banner, 'banner_image');
        return $this->successResponse([], 'تصویر بنر با موفقیت حذف شد.');
    }

    public function storeCover(PromoImageUploadRequest $request, StoryGroup $story_group, PromoMediaService $service): JsonResponse
    {
        return $this->successResponse(MediaResource::make($service->replace($story_group, 'story_cover', $request->file('file'))), 'کاور استوری با موفقیت بارگذاری شد.', 201);
    }

    public function deleteCover(StoryGroup $story_group, PromoMediaService $service): JsonResponse
    {
        $service->delete($story_group, 'story_cover');
        return $this->successResponse([], 'کاور استوری با موفقیت حذف شد.');
    }

    public function storeItem(StoryMediaUploadRequest $request, StoryGroup $story_group, int $story_item, PromoMediaService $service): JsonResponse
    {
        $item = $story_group->items()->findOrFail($story_item);
        return $this->successResponse(MediaResource::make($service->replace($item, 'story_media', $request->file('file'))), 'رسانه استوری با موفقیت بارگذاری شد.', 201);
    }

    public function deleteItem(StoryGroup $story_group, int $story_item, PromoMediaService $service): JsonResponse
    {
        $item = $story_group->items()->findOrFail($story_item);
        $service->delete($item, 'story_media');
        return $this->successResponse([], 'رسانه استوری با موفقیت حذف شد.');
    }
}
