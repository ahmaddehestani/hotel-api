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
        return $this->successResponse(MediaResource::make($service->replace($banner, 'banner_image', $request->file('file'))), 'Banner image uploaded successfully.', 201);
    }

    public function deleteBanner(Banner $banner, PromoMediaService $service): JsonResponse
    {
        $service->delete($banner, 'banner_image');
        return $this->successResponse([], 'Banner image deleted successfully.');
    }

    public function storeCover(PromoImageUploadRequest $request, StoryGroup $story_group, PromoMediaService $service): JsonResponse
    {
        return $this->successResponse(MediaResource::make($service->replace($story_group, 'story_cover', $request->file('file'))), 'Story cover uploaded successfully.', 201);
    }

    public function deleteCover(StoryGroup $story_group, PromoMediaService $service): JsonResponse
    {
        $service->delete($story_group, 'story_cover');
        return $this->successResponse([], 'Story cover deleted successfully.');
    }

    public function storeItem(StoryMediaUploadRequest $request, StoryGroup $story_group, int $story_item, PromoMediaService $service): JsonResponse
    {
        $item = $story_group->items()->findOrFail($story_item);
        return $this->successResponse(MediaResource::make($service->replace($item, 'story_media', $request->file('file'))), 'Story media uploaded successfully.', 201);
    }

    public function deleteItem(StoryGroup $story_group, int $story_item, PromoMediaService $service): JsonResponse
    {
        $item = $story_group->items()->findOrFail($story_item);
        $service->delete($item, 'story_media');
        return $this->successResponse([], 'Story media deleted successfully.');
    }
}
