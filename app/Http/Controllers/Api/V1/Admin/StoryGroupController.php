<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminPromoIndexRequest;
use App\Http\Requests\StoryGroupRequest;
use App\Http\Resources\AdminStoryGroupResource;
use App\Models\StoryGroup;
use Illuminate\Http\JsonResponse;

class StoryGroupController extends ApiBaseController
{
    public function index(AdminPromoIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = StoryGroup::query()->with('coverMedia')->orderBy('sort_order')->orderBy('id');
        if (array_key_exists('is_active', $filters)) $query->where('is_active', (bool) $filters['is_active']);
        if (isset($filters['q'])) $query->where('title', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminStoryGroupResource::collection($query->paginate($filters['per_page'] ?? 20)), 'گروه‌های استوری با موفقیت دریافت شدند.');
    }

    public function store(StoryGroupRequest $request): JsonResponse
    {
        $group = StoryGroup::query()->create($request->validated())->refresh()->load('coverMedia');
        return $this->successResponse(AdminStoryGroupResource::make($group), 'گروه استوری با موفقیت ایجاد شد.', 201);
    }

    public function show(StoryGroup $story_group): JsonResponse
    {
        return $this->successResponse(AdminStoryGroupResource::make($story_group->load(['coverMedia', 'items.storyMedia'])), 'گروه استوری با موفقیت دریافت شد.');
    }

    public function update(StoryGroupRequest $request, StoryGroup $story_group): JsonResponse
    {
        $story_group = app(\App\Services\PromoScheduleService::class)->update($story_group, $request->validated());
        return $this->successResponse(AdminStoryGroupResource::make($story_group->load('coverMedia')), 'گروه استوری با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(StoryGroup $story_group): JsonResponse
    {
        if ($story_group->items()->exists()) return $this->errorResponse('پیش از حذف گروه استوری، آیتم‌های آن را حذف کنید.', 409);
        $story_group->delete();
        return $this->successResponse([], 'گروه استوری با موفقیت حذف شد.');
    }
}
