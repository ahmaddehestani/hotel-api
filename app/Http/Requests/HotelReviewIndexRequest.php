<?php

namespace App\Http\Requests;

class HotelReviewIndexRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'rating' => ['sometimes', 'integer', 'between:1,5'],
            'sort' => ['sometimes', 'in:newest,rating_asc,rating_desc'],
        ];
    }
}
