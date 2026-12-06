<?php

namespace App\Http\Requests;

use App\Rules\ValidMediaUpload;

class LandingFeaturedImageRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['file' => ['required', 'file', new ValidMediaUpload('image')]];
    }
}
