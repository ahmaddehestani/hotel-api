<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminHotelReviewIndexRequest;
use App\Http\Requests\UpdateHotelReviewRequest;
use App\Http\Resources\AdminHotelReviewResource;
use App\Models\Hotel;
use App\Models\HotelReview;
use Illuminate\Http\JsonResponse;

class HotelReviewController extends ApiBaseController
{
    public function index(AdminHotelReviewIndexRequest $request, Hotel $hotel): JsonResponse
    {
        $filters = $request->validated();
        $query = $this->filteredQuery($filters)->where('hotel_id', $hotel->getKey());

        return $this->paginatedResponse(AdminHotelReviewResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Hotel reviews retrieved successfully.');
    }

    public function all(AdminHotelReviewIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();

        return $this->paginatedResponse(AdminHotelReviewResource::collection($this->filteredQuery($filters)->paginate($filters['per_page'] ?? 20)), 'Hotel reviews retrieved successfully.');
    }

    public function show(HotelReview $review): JsonResponse
    {
        return $this->successResponse(AdminHotelReviewResource::make($review), 'Hotel review retrieved successfully.');
    }

    public function update(UpdateHotelReviewRequest $request, Hotel $hotel, HotelReview $review): JsonResponse
    {
        $review = $hotel->reviews()->whereKey($review->getKey())->firstOrFail();
        return $this->saveReview($request, $review);
    }

    public function updateAny(UpdateHotelReviewRequest $request, HotelReview $review): JsonResponse
    {
        return $this->saveReview($request, $review);
    }

    public function destroy(HotelReview $review): JsonResponse
    {
        $review->delete();

        return $this->successResponse([], 'Hotel review deleted successfully.');
    }

    private function saveReview(UpdateHotelReviewRequest $request, HotelReview $review): JsonResponse
    {
        $data = $request->validated();
        if (array_key_exists('manager_reply', $data)) {
            $data['manager_replied_at'] = filled($data['manager_reply']) ? now() : null;
        }
        $review->update($data);
        return $this->successResponse(AdminHotelReviewResource::make($review->refresh()), 'Hotel review updated successfully.');
    }

    private function filteredQuery(array $filters): \Illuminate\Database\Eloquent\Builder
    {
        $query = HotelReview::query()->orderByDesc('created_at')->orderByDesc('id');
        foreach (['hotel_id', 'status', 'rating', 'mobile'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (isset($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(static function ($search) use ($term): void {
                $search->where('author_name', 'like', $term)
                    ->orWhere('mobile', 'like', $term)
                    ->orWhere('body', 'like', $term);
            });
        }

        return $query;
    }
}
