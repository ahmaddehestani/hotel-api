<?php

namespace App\Services;

use Stevebauman\Purify\Facades\Purify;

class LandingContentSanitizer
{
    public function sanitize(string $content): string
    {
        return (string) Purify::config('landing')->clean($content);
    }
}
