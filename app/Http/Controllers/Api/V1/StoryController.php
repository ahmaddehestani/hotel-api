<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\PublicStoryGroupResource;
use App\Models\StoryGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class StoryController extends ApiBaseController
{
    public function index(): JsonResponse
    {
        $validItems = static function ($query): void {
            $query->where(function (Builder $conditions): void {
                $conditions->where(function (Builder $q): void {
                    $q->where('media_type', 'image')->whereHas('storyMedia', fn ($m) => $m->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp']));
                })->orWhere(function (Builder $q): void {
                    $q->where('media_type', 'video')->whereHas('storyMedia', fn ($m) => $m->whereIn('mime_type', ['video/mp4', 'application/mp4', 'video/webm']));
                });
            });
        };
        $groups = StoryGroup::query()->withinDisplayWindow()
            ->whereHas('coverMedia', fn ($q) => $q->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp']))
            ->whereHas('items', $validItems)
            ->with(['coverMedia', 'items' => fn ($q) => $validItems($q), 'items.storyMedia'])
            ->orderBy('sort_order')->orderBy('id')->get();
        return $this->successResponse(PublicStoryGroupResource::collection($groups), 'استوری‌ها با موفقیت دریافت شدند.');
    }
}
