<?php

namespace App\Http\Requests;

class StoreHotelReviewRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'min:2', 'max:120'],
            'mobile' => ['required', 'string', 'regex:/^\\+[1-9][0-9]{1,14}$/'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:5', 'max:5000', 'not_regex:/<\\/?[a-z][^>]*>/i'],
        ];
    }
}
