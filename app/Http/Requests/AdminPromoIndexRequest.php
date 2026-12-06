<?php

namespace App\Http\Requests;

use App\Enums\BannerPlacement;
use Illuminate\Validation\Rule;

class AdminPromoIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'placement' => ['sometimes', Rule::enum(BannerPlacement::class)],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
