<?php

namespace App\Http\Requests;

class AdminArticleIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'article_category_id' => ['sometimes', 'integer', 'exists:article_categories,id'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'is_featured_homepage' => ['sometimes', 'boolean'],
        ]);
    }
}
