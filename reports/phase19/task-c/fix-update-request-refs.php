<?php

$root = __DIR__.'/../../../app/OpenApi';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$changedFiles = 0;
$changedLines = 0;

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }

    $path = $file->getPathname();
    $lines = file($path);
    $fileChanged = false;

    foreach ($lines as $i => $line) {
        if (! str_contains($line, '_update_') || ! str_contains($line, 'WriteRequest')) {
            continue;
        }

        $newLine = preg_replace(
            '~#/components/schemas/([A-Za-z0-9_]+)WriteRequest~',
            '#/components/schemas/$1UpdateRequest',
            $line,
            -1,
            $count
        );

        if ($count > 0 && $newLine !== $line) {
            $lines[$i] = $newLine;
            $fileChanged = true;
            $changedLines += $count;
        }
    }

    if ($fileChanged) {
        file_put_contents($path, implode('', $lines));
        $changedFiles++;
    }
}

echo "Updated {$changedLines} reference(s) across {$changedFiles} file(s).\n";