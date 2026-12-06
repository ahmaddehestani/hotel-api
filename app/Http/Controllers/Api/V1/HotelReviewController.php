<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\HotelReviewIndexRequest;
use App\Http\Requests\StoreHotelReviewRequest;
use App\Services\ReviewSubmissionService;
use App\Http\Resources\HotelReviewResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelReviewController extends ApiBaseController
{
    public function index(HotelReviewIndexRequest $request, Hotel $hotel): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);

        $filters = $request->validated();
        $query = $hotel->approvedReviews();
        if (isset($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }
        match ($filters['sort'] ?? 'newest') {
            'rating_asc' => $query->orderBy('rating')->orderByDesc('created_at')->orderByDesc('id'),
            'rating_desc' => $query->orderByDesc('rating')->orderByDesc('created_at')->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };
        $reviews = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(HotelReviewResource::collection($reviews), 'Hotel reviews retrieved successfully.');
    }

    public function store(StoreHotelReviewRequest $request, Hotel $hotel, ReviewSubmissionService $submissions): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);
        $review = $submissions->submitHotelReview($hotel, $request->validated(), (string) $request->ip());

        return $this->successResponse(HotelReviewResource::make($review), 'Review submitted for moderation.', 201);
    }
}
