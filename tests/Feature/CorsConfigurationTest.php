<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class CorsConfigurationTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cors.allowed_origins' => ['https://admin.example.test']]);
    }

    public function test_preflight_returns_allowed_configured_origin(): void
    {

        $this->call('OPTIONS', '/api/v1/cities', [], [], [], [
            'HTTP_ORIGIN' => 'https://admin.example.test',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization',
        ])->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'https://admin.example.test');
    }

    public function test_preflight_does_not_allow_unlisted_origin(): void
    {
        $response = $this->call('OPTIONS', '/api/v1/cities', [], [], [], [
            'HTTP_ORIGIN' => 'https://evil.example.test',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization',
        ]);

        $allowedOrigin = $response->headers->get('Access-Control-Allow-Origin');
        $this->assertNotSame('https://evil.example.test', $allowedOrigin);
        $this->assertNotSame('*', $allowedOrigin);
    }
}
