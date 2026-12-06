<?php

declare(strict_types=1);

$rows = json_decode(file_get_contents(__DIR__.'/final-changed-files.json'), true) ?: [];
$types = ['Added' => 0, 'Modified' => 0, 'Deleted' => 0];
$added = 0;
$deleted = 0;
foreach ($rows as $row) {
    $types[$row['type']] = ($types[$row['type']] ?? 0) + 1;
    $added += (int) $row['added'];
    $deleted += (int) $row['deleted'];
}

echo json_encode([
    'files' => count($rows),
    'types' => $types,
    'lines_added' => $added,
    'lines_deleted' => $deleted,
], JSON_PRETTY_PRINT).PHP_EOL;