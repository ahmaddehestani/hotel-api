<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\FaqScope;
use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminLandingIndexRequest;
use App\Http\Requests\LandingFeaturedImageRequest;
use App\Http\Requests\LandingHotelReplaceRequest;
use App\Http\Requests\LandingRequest;
use App\Http\Resources\AdminLandingResource;
use App\Http\Resources\MediaResource;
use App\Models\Landing;
use App\Rules\ValidMediaUpload;
use App\Services\FaqService;
use App\Services\LandingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class LandingController extends ApiBaseController
{
    public function index(AdminLandingIndexRequest $request, LandingService $landings): JsonResponse
    {
        $filters = $request->validated();
        $query = Landing::query()->with(['category', 'featuredImageMedia'])->orderBy('title')->orderBy('id');

        if (isset($filters['q'])) {
            $query->where(fn ($search) => $search->where('title', 'like', '%'.$filters['q'].'%')
                ->orWhere('excerpt', 'like', '%'.$filters['q'].'%'));
        }
        if (isset($filters['landing_category_id'])) {
            $query->where('landing_category_id', $filters['landing_category_id']);
        }
        if (array_key_exists('is_active', $filters)) {
            $query->where('is_active', (bool) $filters['is_active']);
        }
        if (array_key_exists('is_published', $filters)) {
            $filters['is_published']
                ? $query->whereNotNull('published_at')
                : $query->whereNull('published_at');
        }
        if (array_key_exists('is_featured_homepage', $filters)) {
            $query->where('is_featured_homepage', (bool) $filters['is_featured_homepage']);
        }

        return $this->paginatedResponse(
            AdminLandingResource::collection($query->paginate($filters['per_page'] ?? 20)),
            'Landings retrieved successfully.'
        );
    }

    public function store(LandingRequest $request, LandingService $landings, FaqService $faqs): JsonResponse
    {
        $landing = $landings->create($request->validated());

        return $this->successResponse(AdminLandingResource::make($this->loadManageRelations($landing, $faqs)), 'Landing created successfully.', 201);
    }

    public function show(Landing $landing, FaqService $faqs): JsonResponse
    {
        return $this->successResponse(AdminLandingResource::make($this->loadManageRelations($landing, $faqs)), 'Landing retrieved successfully.');
    }

    public function update(LandingRequest $request, Landing $landing, LandingService $landings, FaqService $faqs): JsonResponse
    {
        $landing = $landings->update($landing, $request->validated());

        return $this->successResponse(AdminLandingResource::make($this->loadManageRelations($landing, $faqs)), 'Landing updated successfully.');
    }

    public function destroy(Landing $landing): JsonResponse
    {
        \Illuminate\Support\Facades\DB::transaction(fn () => $landing->delete(), 3);

        return $this->successResponse([], 'Landing deleted successfully.');
    }

    public function replaceHotels(LandingHotelReplaceRequest $request, Landing $landing, LandingService $landings, FaqService $faqs): JsonResponse
    {
        $landing = $landings->replaceHotels($landing, $request->validated('hotel_ids'));

        return $this->successResponse(AdminLandingResource::make($this->loadManageRelations($landing, $faqs)), 'Landing hotels replaced successfully.');
    }

    public function storeFeaturedImage(LandingFeaturedImageRequest $request, Landing $landing): JsonResponse
    {
        $details = ValidMediaUpload::inspect($request->file('file'));
        abort_if($details === null, 422, 'The uploaded image is invalid.');

        $media = $landing->addMediaFromRequest('file')
            ->usingFileName(Str::uuid()->toString().'.'.$details['extension'])
            ->toMediaCollection('featured_image', 'public');

        return $this->successResponse(MediaResource::make($media), 'Landing featured image uploaded successfully.', 201);
    }

    public function deleteFeaturedImage(Landing $landing): JsonResponse
    {
        $landing->clearMediaCollection('featured_image');

        return $this->successResponse([], 'Landing featured image deleted successfully.');
    }

    private function loadManageRelations(Landing $landing, FaqService $faqs): Landing
    {
        $landing->load([
            'category',
            'featuredImageMedia',
            'hotels' => fn ($query) => $query
                ->with(['city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])
                ->withAvg('approvedReviews', 'rating'),
            'slugHistory' => fn ($query) => $query->orderBy('id'),
        ]);
        $items = $faqs->administrativeItems(FaqScope::Landing, (int) $landing->getKey());
        $landing->setRelation('faqBankItems', $items['bank_items']);
        $landing->setRelation('customFaqItems', $items['custom_items']);

        return $landing;
    }
}
