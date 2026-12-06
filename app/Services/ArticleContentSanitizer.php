<?php

namespace App\Services;

use App\Models\Article;
use Stevebauman\Purify\Facades\Purify;

class ArticleContentSanitizer
{
    public function sanitize(Article $article, string $content): string
    {
        $clean = (string) Purify::config('article')->clean($content);

        if (! class_exists(\DOMDocument::class)) {
            return preg_replace('/<img\b[^>]*>/i', '', $clean) ?? '';
        }

        $allowed = [];
        if ($article->exists) {
            foreach ($article->getMedia('content') as $media) {
                $allowed[$media->getUrl()] = true;
                $allowed[$media->getFullUrl()] = true;
            }
        }

        $document = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="article-content">'.$clean.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($document);
        $root = $xpath->query('//*[@id="article-content"]')?->item(0);
        if (! $root) {
            return '';
        }

        foreach (iterator_to_array($xpath->query('.//img', $root) ?: []) as $image) {
            $src = html_entity_decode((string) $image->getAttribute('src'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (! isset($allowed[$src])) {
                $image->parentNode?->removeChild($image);
            }
        }

        $html = '';
        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }
}
