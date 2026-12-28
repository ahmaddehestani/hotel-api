<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminAttractionIndexRequest;
use App\Http\Requests\AttractionFeaturedImageRequest;
use App\Http\Requests\AttractionGalleryReorderRequest;
use App\Http\Requests\AttractionGalleryUploadRequest;
use App\Http\Requests\AttractionRequest;
use App\Http\Resources\AdminAttractionResource;
use App\Http\Resources\MediaResource;
use App\Models\Attraction;
use App\Rules\ValidMediaUpload;
use App\Services\AttractionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class AttractionController extends ApiBaseController
{
    public function index(AdminAttractionIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Attraction::query()->with(['category', 'city.province', 'featuredImageMedia'])->orderBy('name')->orderBy('id');
        if (isset($filters['q'])) $query->where(fn ($q) => $q->where('name', 'like', '%'.$filters['q'].'%')->orWhere('excerpt', 'like', '%'.$filters['q'].'%'));
        if (isset($filters['attraction_category_id'])) $query->where('attraction_category_id', $filters['attraction_category_id']);
        if (isset($filters['city_id'])) $query->where('city_id', $filters['city_id']);
        if (array_key_exists('is_active', $filters)) $query->where('is_active', (bool) $filters['is_active']);
        if (array_key_exists('is_published', $filters)) $filters['is_published'] ? $query->whereNotNull('published_at') : $query->whereNull('published_at');
        return $this->paginatedResponse(AdminAttractionResource::collection($query->paginate($filters['per_page'] ?? 20)), 'جاذبه‌ها با موفقیت دریافت شدند.');
    }
    public function store(AttractionRequest $request, AttractionService $service): JsonResponse
    {
        $item = $service->create($request->validated());
        return $this->successResponse(AdminAttractionResource::make($this->loadRelations($item)), 'جاذبه با موفقیت ایجاد شد.', 201);
    }
    public function show(Attraction $attraction): JsonResponse
    {
        return $this->successResponse(AdminAttractionResource::make($this->loadRelations($attraction)), 'جاذبه با موفقیت دریافت شد.');
    }
    public function update(AttractionRequest $request, Attraction $attraction, AttractionService $service): JsonResponse
    {
        $item = $service->update($attraction, $request->validated());
        return $this->successResponse(AdminAttractionResource::make($this->loadRelations($item)), 'جاذبه با موفقیت به‌روزرسانی شد.');
    }
    public function destroy(Attraction $attraction): JsonResponse
    {
        DB::transaction(fn () => $attraction->delete(), 3);
        return $this->successResponse([], 'جاذبه با موفقیت حذف شد.');
    }
    public function storeFeaturedImage(AttractionFeaturedImageRequest $request, Attraction $attraction): JsonResponse
    {
        $details = ValidMediaUpload::inspect($request->file('file'));
        abort_if($details === null || $details['type'] !== 'image' || $details['mime'] === 'image/gif', 422, 'تصویر بارگذاری‌شده نامعتبر است.');
        $media = $attraction->addMediaFromRequest('file')->usingFileName(Str::uuid().'.'.$details['extension'])->toMediaCollection('featured_image', 'public');
        return $this->successResponse(MediaResource::make($media), 'تصویر شاخص جاذبه با موفقیت بارگذاری شد.', 201);
    }
    public function deleteFeaturedImage(Attraction $attraction): JsonResponse
    {
        $attraction->clearMediaCollection('featured_image');
        return $this->successResponse([], 'تصویر شاخص جاذبه با موفقیت حذف شد.');
    }
    public function storeGallery(AttractionGalleryUploadRequest $request, Attraction $attraction): JsonResponse
    {
        $stored = [];
        foreach ($request->file('files', []) as $file) {
            $details = ValidMediaUpload::inspect($file);
            abort_if($details === null || $details['type'] !== 'image' || $details['mime'] === 'image/gif', 422, 'یکی از تصاویر بارگذاری‌شده گالری نامعتبر است.');
        }
        try {
            foreach ($request->file('files', []) as $file) {
                $details = ValidMediaUpload::inspect($file);
                $stored[] = $attraction->addMedia($file)->usingFileName(Str::uuid().'.'.$details['extension'])->toMediaCollection('gallery', 'public');
            }
        } catch (Throwable $exception) {
            foreach ($stored as $media) {
                try {
                    $media->delete();
                } catch (Throwable) {
                    report($exception);
                }
            }

            throw $exception;
        }
        return $this->successResponse(MediaResource::collection(collect($stored)), 'تصاویر گالری جاذبه با موفقیت بارگذاری شدند.', 201);
    }
    public function deleteGalleryMedia(Attraction $attraction, int $media): JsonResponse
    {
        $attraction->galleryMedia()->whereKey($media)->firstOrFail()->delete();
        return $this->successResponse([], 'تصویر گالری جاذبه با موفقیت حذف شد.');
    }
    public function reorderGallery(AttractionGalleryReorderRequest $request, Attraction $attraction): JsonResponse
    {
        $ids = array_map('intval', $request->validated('media_ids'));
        $media = $attraction->galleryMedia()->whereIn('id', $ids)->get()->keyBy('id');
        abort_if($media->count() !== count($ids), 422, 'تمام رسانه‌ها باید متعلق به گالری همین جاذبه باشند.');
        DB::transaction(function () use ($ids, $media): void {
            foreach ($ids as $order => $id) { $item = $media->get($id); $item->order_column = $order + 1; $item->save(); }
        }, 3);
        return $this->successResponse(MediaResource::collection($attraction->refresh()->galleryMedia()->get()), 'ترتیب گالری جاذبه با موفقیت به‌روزرسانی شد.');
    }
    private function loadRelations(Attraction $item): Attraction
    {
        return $item->load(['category', 'city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia', 'galleryMedia', 'slugHistory' => fn ($q) => $q->orderBy('id'), 'hotels' => fn ($q) => $q->with(['city.province', 'featuredImageMedia'])]);
    }
}
