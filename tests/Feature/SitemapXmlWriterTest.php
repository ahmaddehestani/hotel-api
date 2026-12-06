<?php

namespace Tests\Feature;

use App\Services\SitemapXmlWriter;
use Tests\TestCase;

class SitemapXmlWriterTest extends TestCase
{
    public function test_xml_escapes_urls_and_preserves_lastmod(): void
    {
        $stream = fopen('php://temp', 'w+');
        $result = app(SitemapXmlWriter::class)->write($stream, [['loc' => 'https://example.test/a?x=1&y=2', 'lastmod' => '2026-01-01']]);
        rewind($stream);
        $xml = stream_get_contents($stream);
        $this->assertSame(1, $result['count']);
        $this->assertStringContainsString('x=1&amp;y=2', $xml);
        $this->assertStringContainsString('<lastmod>2026-01-01</lastmod>', $xml);
        fclose($stream);
    }
}
