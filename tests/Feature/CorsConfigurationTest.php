<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class CorsConfigurationTest extends DomainApiTestCase
{
    public function test_preflight_returns_allowed_configured_origin(): void
    {
        config(['cors.allowed_origins' => ['https://admin.example.test']]);

        $this->call('OPTIONS', '/api/v1/cities', [], [], [], [
            'HTTP_ORIGIN' => 'https://admin.example.test',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization',
        ])->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'https://admin.example.test');
    }

    public function test_preflight_does_not_allow_unlisted_origin(): void
    {
        config(['cors.allowed_origins' => ['https://admin.example.test']]);

        $response = $this->call('OPTIONS', '/api/v1/cities', [], [], [], [
            'HTTP_ORIGIN' => 'https://evil.example.test',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization',
        ]);

        $this->assertFalse($response->headers->has('Access-Control-Allow-Origin'));
    }
}
