<?php

namespace App\Http\Requests;

use App\Enums\ReviewStatus;
use Illuminate\Validation\Rule;

class AdminHotelReviewIndexRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'hotel_id' => ['sometimes', 'integer', 'exists:hotels,id'],
            'status' => ['sometimes', Rule::enum(ReviewStatus::class)],
            'rating' => ['sometimes', 'integer', 'between:1,5'],
            'date_from' => ['sometimes', 'date_format:Y-m-d'],
            'date_to' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'q' => ['sometimes', 'string', 'max:255'],
            'mobile' => ['sometimes', 'string', 'regex:/^\\+[1-9][0-9]{1,14}$/'],
        ];
    }
}
