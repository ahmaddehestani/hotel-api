<?php

namespace App\Http\Requests;

class PublicAttractionIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'category_id' => ['sometimes', 'integer', 'exists:attraction_categories,id'],
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'province_id' => ['sometimes', 'integer', 'exists:provinces,id'],
        ]);
    }
}
