<?php

namespace App\Services;

use Illuminate\Support\Str;

class SitemapFrontendOrigin
{
    /** Resolve the configured frontend origin; never fall back to request host. */
    public function resolve(): ?string
    {
        $url = config('seo.frontend_url');
        if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) return null;
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['query']) || isset($parts['fragment']) || ! in_array($parts['path'] ?? '', ['', '/'], true)) return null;

        return Str::of($url)->rtrim('/')->toString();
    }
}
