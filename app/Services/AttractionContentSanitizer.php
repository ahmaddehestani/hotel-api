<?php

namespace App\Services;

use Stevebauman\Purify\Facades\Purify;

class AttractionContentSanitizer
{
    public function sanitize(string $content): string
    {
        $clean = (string) Purify::config('article')->clean($content);
        // Article's allowlist may preserve images; attraction content accepts text and links only.
        return preg_replace('/<img\b[^>]*>/i', '', $clean) ?? '';
    }
}
