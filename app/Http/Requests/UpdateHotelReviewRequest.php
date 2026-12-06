<?php

namespace App\Http\Requests;

use App\Enums\ReviewStatus;
use Illuminate\Validation\Rule;

class UpdateHotelReviewRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['sometimes', 'string', 'min:2', 'max:120'],
            'rating' => ['sometimes', 'integer', 'between:1,5'],
            'body' => ['sometimes', 'string', 'min:5', 'max:5000', 'not_regex:/<\\/?[a-z][^>]*>/i'],
            'status' => ['sometimes', Rule::enum(ReviewStatus::class)],
            'manager_reply' => ['sometimes', 'nullable', 'string', 'max:5000', 'not_regex:/<\\/?[a-z][^>]*>/i'],
        ];
    }
}
