<?php

namespace Tests\Feature;

use App\Services\SitemapFrontendOrigin;
use Tests\Support\DomainApiTestCase;

class SitemapFrontendOriginTest extends DomainApiTestCase
{
    public function test_origin_uses_only_valid_frontend_configuration(): void
    {
        $service = app(SitemapFrontendOrigin::class);
        config(['seo.frontend_url' => null]);
        $this->assertNull($service->resolve());
        config(['seo.frontend_url' => 'https://user:password@example.test']);
        $this->assertNull($service->resolve());
        config(['seo.frontend_url' => 'https://example.test/']);
        $this->assertSame('https://example.test', $service->resolve());
    }
}
