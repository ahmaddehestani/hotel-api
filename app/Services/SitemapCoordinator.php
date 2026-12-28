<?php

namespace App\Services;

use RuntimeException;

class SitemapCoordinator
{
    public function __construct(private SitemapEntrySource $source, private SitemapXmlWriter $writer) {}

    public function root(): string
    {
        // Bounded by the protocol entry limit; retain the latest lastmod on duplicates.
        $entries = [];
        foreach ($this->source->entries() as $entry) {
            $url = $entry['loc'];
            if (! isset($entries[$url])) {
                if (count($entries) >= SitemapXmlWriter::MAX_URLS) throw new RuntimeException('تعداد نشانی‌های نقشه سایت از حد مجاز گذشته است.');
                $entries[$url] = $entry;
            } elseif (($entry['lastmod'] ?? '') > ($entries[$url]['lastmod'] ?? '')) {
                $entries[$url] = $entry;
            }
        }
        $stream = fopen('php://temp/maxmemory:2097152', 'w+');
        if ($stream === false) throw new RuntimeException('Unable to allocate sitemap stream.');
        try {
            $this->writer->write($stream, $entries);
            rewind($stream);
            $xml = stream_get_contents($stream);
            if ($xml === false) throw new RuntimeException('Unable to read sitemap.');
            return $xml;
        } finally { fclose($stream); }
    }
}
