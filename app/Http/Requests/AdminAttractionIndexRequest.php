<?php

namespace App\Http\Requests;

class AdminAttractionIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'attraction_category_id' => ['sometimes', 'integer', 'exists:attraction_categories,id'],
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
