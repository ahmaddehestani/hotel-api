<?php

namespace Tests\Feature;

use App\Services\SitemapCoordinator;
use App\Services\SitemapEntrySource;
use App\Services\SitemapXmlWriter;
use Generator;
use RuntimeException;
use Tests\TestCase;

class SitemapLimitsTest extends TestCase
{
    public function test_coordinator_rejects_more_than_protocol_url_cap(): void
    {
        $source = $this->createMock(SitemapEntrySource::class);
        $source->method('entries')->willReturnCallback(function (): Generator {
            for ($i = 0; $i <= SitemapXmlWriter::MAX_URLS; $i++) {
                yield ['loc' => 'https://example.test/page-'.$i, 'lastmod' => null];
            }
        });

        $coordinator = new SitemapCoordinator($source, app(SitemapXmlWriter::class));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('تعداد نشانی‌های نقشه سایت از حد مجاز گذشته است.');
        $coordinator->root();
    }

    public function test_writer_rejects_oversized_page_before_footer(): void
    {
        $stream = fopen('php://temp', 'w+');
        $huge = str_repeat('a', SitemapXmlWriter::MAX_BYTES);
        $this->expectException(\InvalidArgumentException::class);
        try {
            app(SitemapXmlWriter::class)->write($stream, [['loc' => 'https://example.test/'.$huge, 'lastmod' => null]]);
        } finally {
            fclose($stream);
        }
    }

    public function test_public_sitemap_returns_service_unavailable_when_limits_exceeded(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $this->mock(SitemapCoordinator::class, function ($mock): void {
            $mock->shouldReceive('root')->once()->andThrow(new RuntimeException('تعداد نشانی‌های نقشه سایت از حد مجاز گذشته است.'));
        });

        $this->get('/sitemap.xml')->assertStatus(503);
    }
}