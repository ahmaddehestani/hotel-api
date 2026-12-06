<?php

namespace App\Http\Requests;

class StoryMediaUploadRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['file' => ['required', 'file']]; }
}
