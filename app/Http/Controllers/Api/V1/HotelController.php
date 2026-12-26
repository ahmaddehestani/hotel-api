<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicHotelIndexRequest;
use App\Http\Resources\HotelListResource;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Services\HotelPriceQuery;
use App\Services\FaqService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;

class HotelController extends ApiBaseController
{
    public function index(PublicHotelIndexRequest $request, HotelPriceQuery $prices): JsonResponse
    {
        $filters = $request->validated();

        $query = Hotel::query()
            ->where('is_active', true)
            ->where('is_published', true)
            ->with(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType' => fn ($query) => $query->where('is_active', true), 'featuredImageMedia'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        if (isset($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('full_name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('description', 'like', '%'.$filters['q'].'%')
                    ->orWhere('short_description', 'like', '%'.$filters['q'].'%');
            });
        }

        if (isset($filters['city_id'])) {
            $query->where('city_id', $filters['city_id']);
        }

        foreach (['hotel_type_id'] as $filter) {
            if (isset($filters[$filter])) $query->where($filter, $filters[$filter]);
        }

        if (array_key_exists('is_hunt', $filters)) {
            $query->where('is_hunt', (bool) $filters['is_hunt']);
        }

        if (isset($filters['star_rating'])) $query->where('star_rating', $filters['star_rating']);

        $hasStay = isset($filters['check_in'], $filters['check_out']);
        $hasPriceRange = isset($filters['min_price']) || isset($filters['max_price']);
        if (isset($filters['meal_plan']) || $hasPriceRange) {
            $query->whereHas('rooms', function ($rooms) use ($filters): void {
                $rooms->where('is_active', true)->whereHas('mealPlans', function ($plans) use ($filters): void {
                    $plans->where('is_active', true)->when(isset($filters['meal_plan']), fn ($planQuery) => $planQuery->where('meal_plan_type', $filters['meal_plan']));
                });
            });
        }

        if ($hasStay) {
            $start = CarbonImmutable::createFromFormat('!Y-m-d', $filters['check_in'], 'Asia/Tehran');
            $nights = (int) $start->diffInDays(CarbonImmutable::createFromFormat('!Y-m-d', $filters['check_out'], 'Asia/Tehran'));
            $known = $prices->hasCompleteStay($filters, $nights);
            $candidate = $prices->stayPrice($filters, $nights, $hasPriceRange);
            $query->selectSub($candidate, 'display_price_raw')
                ->selectSub($prices->stayPrice($filters, $nights, $hasPriceRange, 'total'), 'total_price')
                ->selectSub($prices->stayPrice($filters, $nights, $hasPriceRange, 'plan'), 'display_room_meal_plan_id')
                ->where(fn ($priceQuery) => $priceQuery->whereNotExists($known)->orWhereExists($candidate));
            if (isset($filters['sort_by'])) {
                $direction = $filters['sort_by'] === 'price_desc' ? 'DESC' : 'ASC';
                $query->orderByRaw('CASE WHEN display_price_raw IS NULL THEN 1 ELSE 0 END ASC')
                    ->orderBy('display_price_raw', $direction)->orderByDesc('is_hunt')->orderBy('sort_order')->orderBy('name')->orderBy('id');
            } else {
                $query->orderByDesc('is_hunt')->orderBy('sort_order')->orderBy('name')->orderBy('id');
            }
        } else {
            $basePrice = $prices->basePrice($filters, $hasPriceRange);
            $basePlan = $prices->basePricePlan($filters, $hasPriceRange);
            $query->selectSub($basePrice, 'display_price_raw')->selectSub($basePlan, 'display_room_meal_plan_id');
            if ($hasPriceRange) {
                $known = $prices->hasBasePrice($filters);
                $candidate = $prices->basePrice($filters, true);
                $query->where(fn ($priceQuery) => $priceQuery->whereNotExists($known)->orWhereExists($candidate));
            }
            if (isset($filters['sort_by'])) {
                $direction = $filters['sort_by'] === 'price_desc' ? 'DESC' : 'ASC';
                $query->orderByRaw('CASE WHEN display_price_raw IS NULL THEN 1 ELSE 0 END ASC')
                    ->orderBy('display_price_raw', $direction)->orderByDesc('is_hunt')->orderBy('sort_order')->orderBy('name')->orderBy('id');
            } else {
                $query->orderByDesc('is_hunt')->orderBy('sort_order')->orderBy('name')->orderBy('id');
            }
        }

        $hotels = $query->paginate($filters['per_page'] ?? 20);
        foreach ($hotels as $hotel) $hotel->setAttribute('price_basis', $hasStay ? 'stay_average' : 'base_price');

        return $this->paginatedResponse(HotelListResource::collection($hotels), 'Hotels retrieved successfully.');
    }

    public function show(Hotel $hotel, FaqService $faqs): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);

        $hotel->load([
            'city.featuredImageMedia',
            'city.province.featuredImageMedia',
            'hotelType' => fn ($query) => $query->where('is_active', true),
            'featuredImageMedia',
            'seoMetadata.ogImage',
            'introVideoMedia',
            'introVideoPosterMedia',
            'street',
            'amenities.category',
            'amenities.imageMedia',
            'rooms' => fn ($rooms) => $rooms->where('is_active', true)
                ->whereHas('mealPlans', fn ($plans) => $plans->where('is_active', true))
                ->with(['featuredImageMedia', 'mealPlans' => fn ($plans) => $plans->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
                ->orderBy('sort_order')->orderBy('id'),
            'galleryMedia.galleryCategory',
            'attractions' => fn ($query) => $query->publiclyAvailable()->with(['category', 'featuredImageMedia']),
            'policies' => fn ($query) => $query->orderBy('sort_order'),
        ])->loadAvg('approvedReviews', 'rating')->loadCount('approvedReviews');
        $hotel->setRelation('faqEntries', $faqs->publicItems(\App\Enums\FaqScope::Hotel, (int) $hotel->getKey()));

        return $this->successResponse(HotelResource::make($hotel), 'Hotel retrieved successfully.');
    }
}
