<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FaqScope;
use App\Http\Requests\PublicLandingIndexRequest;
use App\Http\Resources\LandingResource;
use App\Models\Landing;
use App\Services\FaqService;
use App\Services\LandingService;
use Illuminate\Http\JsonResponse;

class LandingController extends ApiBaseController
{
    public function index(PublicLandingIndexRequest $request, LandingService $landings): JsonResponse
    {
        $filters = $request->validated();
        $query = Landing::query()
            ->publiclyAvailable()
            ->with(['category', 'featuredImageMedia', ...$landings->hotelRelations()])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if (isset($filters['category_id'])) {
            $query->where('landing_category_id', $filters['category_id']);
        }

        if (isset($filters['q'])) {
            $query->where(function ($search) use ($filters): void {
                $search->where('title', 'like', '%'.$filters['q'].'%')
                    ->orWhere('excerpt', 'like', '%'.$filters['q'].'%');
            });
        }

        $items = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(LandingResource::collection($items), 'Landings retrieved successfully.');
    }

    public function show(Landing $landing, FaqService $faqs, LandingService $landings): JsonResponse
    {
        abort_unless(Landing::query()->publiclyAvailable()->whereKey($landing->getKey())->exists(), 404);
        $landing->load(['category', 'featuredImageMedia', 'seoMetadata.ogImage', ...$landings->hotelRelations()]);
        $landing->setRelation('faqEntries', $faqs->publicItems(FaqScope::Landing, (int) $landing->getKey()));

        return $this->successResponse(LandingResource::make($landing), 'Landing retrieved successfully.');
    }
}
