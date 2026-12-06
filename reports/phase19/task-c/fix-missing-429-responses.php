<?php

$r429 = "new OA\\Response(response: '429', description: 'Rate limit exceeded.', content: [new OA\\MediaType(mediaType: 'application/json', schema: new OA\\Schema(ref: '#/components/schemas/ApiError'))]), ";

$root = __DIR__.'/../../../app/OpenApi';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$changed = 0;

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }

    $lines = file($file->getPathname());
    $fileChanged = false;

    foreach ($lines as $i => $line) {
        if (! str_contains($line, "operationId: 'api_v1_") || str_contains($line, "response: '429'")) {
            continue;
        }

        if (! str_contains($line, '], security:')) {
            continue;
        }

        $lines[$i] = str_replace('], security:', ", {$r429}], security:", $line);
        $fileChanged = true;
        $changed++;
    }

    if ($fileChanged) {
        file_put_contents($file->getPathname(), implode('', $lines));
        echo 'updated '.basename($file->getPathname()).PHP_EOL;
    }
}

echo "operations updated: {$changed}\n";