<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AdminLandingIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'landing_category_id' => ['sometimes', 'integer', 'exists:landing_categories,id'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'is_featured_homepage' => ['sometimes', 'boolean'],
        ]);
    }
}
