<?php

namespace App\Http\Requests;

use App\Rules\ValidMediaUpload;

class AttractionGalleryUploadRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['files' => ['required', 'array', 'min:1', 'max:20'], 'files.*' => ['required', 'file', new ValidMediaUpload('image')]]; }
}
