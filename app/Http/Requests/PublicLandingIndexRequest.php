<?php

namespace App\Http\Requests;

class PublicLandingIndexRequest extends PublicPaginationRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'q' => ['sometimes', 'string', 'max:150'],
            'category_id' => ['sometimes', 'integer', 'exists:landing_categories,id'],
        ]);
    }
}
