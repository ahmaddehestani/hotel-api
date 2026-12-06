<?php

namespace App\Http\Requests;

class AttractionGalleryReorderRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['media_ids' => ['required', 'array', 'min:1'], 'media_ids.*' => ['required', 'integer', 'distinct']]; }
}
