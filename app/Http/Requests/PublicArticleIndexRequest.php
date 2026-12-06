<?php

namespace App\Http\Requests;

class PublicArticleIndexRequest extends PublicPaginationRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'category_id' => ['sometimes', 'integer', 'exists:article_categories,id'],
            'q' => ['sometimes', 'string', 'max:150'],
            'title' => ['sometimes', 'string', 'max:150'],
            'excerpt' => ['sometimes', 'string', 'max:500'],
        ]);
    }
}
