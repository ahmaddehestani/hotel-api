<?php

$root = __DIR__.'/../../../app/OpenApi';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }

    $path = $file->getPathname();
    $content = file_get_contents($path);
    $updated = str_replace('##/components', '#/components', $content);
    $updated = str_replace('DailyPriceUpdateRequest', 'DailyPriceWriteRequest', $updated);
    $updated = str_replace('BulkPriceUpdateRequest', 'BulkPriceWriteRequest', $updated);
    $updated = str_replace('SeoMetadataUpdateRequest', 'SeoMetadataWriteRequest', $updated);

    if ($updated !== $content) {
        file_put_contents($path, $updated);
        echo 'fixed: '.basename($path).PHP_EOL;
    }
}