<?php

namespace App\Services;

use InvalidArgumentException;

/** Incremental XML page writer; callers provide already eligible canonical entries. */
class SitemapXmlWriter
{
    public const MAX_URLS = 50000;
    public const MAX_BYTES = 52428800;
    private const HEADER = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    private const FOOTER = "</urlset>\n";

    /**
     * Writes one bounded page to a stream. The caller must handle an entry that
     * does not fit before emitting the next page, and must deduplicate entries.
     *
     * @param resource $stream
     * @param iterable<array{loc:string,lastmod?:?string}> $entries
     * @return array{count:int,bytes:int}
     */
    public function write($stream, iterable $entries): array
    {
        if (! is_resource($stream)) throw new InvalidArgumentException('A writable stream is required.');
        $count = 0;
        $bytes = strlen(self::HEADER) + strlen(self::FOOTER);
        $this->writeAll($stream, self::HEADER);
        foreach ($entries as $entry) {
            $url = $entry['loc'] ?? '';
            if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL) || ! in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                throw new InvalidArgumentException('A valid absolute HTTP(S) URL is required.');
            }
            $escape = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $item = '<url><loc>'.$escape($url).'</loc>';
            if (! empty($entry['lastmod'])) $item .= '<lastmod>'.$escape($entry['lastmod']).'</lastmod>';
            $item .= "</url>\n";
            if (++$count > self::MAX_URLS || $bytes + strlen($item) > self::MAX_BYTES) {
                throw new InvalidArgumentException('Sitemap page limit exceeded; split the input before writing.');
            }
            $this->writeAll($stream, $item);
            $bytes += strlen($item);
        }
        $this->writeAll($stream, self::FOOTER);
        return ['count' => $count, 'bytes' => $bytes];
    }

    private function writeAll($stream, string $data): void
    {
        while ($data !== '') {
            $written = fwrite($stream, $data);
            if ($written === false || $written === 0) throw new \RuntimeException('Unable to write sitemap.');
            $data = substr($data, $written);
        }
    }
}
