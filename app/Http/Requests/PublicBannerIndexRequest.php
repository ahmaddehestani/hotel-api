<?php

namespace App\Http\Requests;

use App\Enums\BannerPlacement;
use Illuminate\Validation\Rule;

class PublicBannerIndexRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['placement' => ['sometimes', Rule::enum(BannerPlacement::class)]]; }
}
