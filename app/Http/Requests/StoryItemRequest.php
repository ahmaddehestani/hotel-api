<?php

namespace App\Http\Requests;

use App\Enums\StoryMediaType;
use App\Rules\SafePromoLink;
use Illuminate\Validation\Rule;

class StoryItemRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'media_type' => [...$this->requiredForCreate(), Rule::enum(StoryMediaType::class)],
            'link_url' => ['sometimes', 'nullable', 'string', 'max:2048', new SafePromoLink],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
            'duration_seconds' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:65535'],
        ];
    }
}
