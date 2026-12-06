<?php

namespace App\Http\Requests;

use App\Enums\BannerPlacement;
use App\Rules\SafePromoLink;
use Illuminate\Validation\Rule;

class BannerRequest extends ApiFormRequest
{
    use \App\Http\Requests\Concerns\ValidatesDisplayWindow;

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => [...$this->requiredForCreate(), 'string', 'max:200'],
            'placement' => [...$this->requiredForCreate(), Rule::enum(BannerPlacement::class)],
            'link_url' => ['sometimes', 'nullable', 'string', 'max:2048', new SafePromoLink],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['sometimes', 'boolean'],
            'starts_at' => ['sometimes', 'nullable', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
