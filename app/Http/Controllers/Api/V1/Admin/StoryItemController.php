<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Requests\StoryItemRequest;
use App\Http\Resources\AdminStoryItemResource;
use App\Models\StoryGroup;
use App\Models\StoryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoryItemController extends ApiBaseController
{
    public function index(PublicIndexRequest $request, StoryGroup $story_group): JsonResponse
    {
        $query = $story_group->items()->with('storyMedia');
        return $this->paginatedResponse(AdminStoryItemResource::collection($query->paginate($request->validated('per_page', 20))), 'Story items retrieved successfully.');
    }

    public function store(StoryItemRequest $request, StoryGroup $story_group): JsonResponse
    {
        $item = $story_group->items()->create($request->validated())->refresh()->load('storyMedia');
        return $this->successResponse(AdminStoryItemResource::make($item), 'Story item created successfully.', 201);
    }

    public function show(StoryGroup $story_group, int $story_item): JsonResponse
    {
        $item = $story_group->items()->with('storyMedia')->findOrFail($story_item);
        return $this->successResponse(AdminStoryItemResource::make($item), 'Story item retrieved successfully.');
    }

    public function update(StoryItemRequest $request, StoryGroup $story_group, int $story_item): JsonResponse
    {
        $item = DB::transaction(function () use ($request, $story_group, $story_item): StoryItem {
            $item = $story_group->items()->lockForUpdate()->findOrFail($story_item);
            $data = $request->validated();
            if (isset($data['media_type']) && $data['media_type'] !== $item->media_type->value && $item->storyMedia()->exists()) {
                throw ValidationException::withMessages(['media_type' => 'Remove the existing media before changing its type.']);
            }
            $item->update($data);
            return $item->refresh()->load('storyMedia');
        }, 3);
        return $this->successResponse(AdminStoryItemResource::make($item), 'Story item updated successfully.');
    }

    public function destroy(StoryGroup $story_group, int $story_item): JsonResponse
    {
        $story_group->items()->findOrFail($story_item)->delete();
        return $this->successResponse([], 'Story item deleted successfully.');
    }
}
