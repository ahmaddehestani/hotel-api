<?php

$path = __DIR__.'/../../../app/OpenApi/ApiDocumentation.php';
$lines = file($path);
$changed = 0;

foreach ($lines as $index => $line) {
    if (str_contains($line, 'api_v1_admin_amenity_categories_update_') && str_contains($line, 'AmenityCategoryWriteRequest')) {
        $lines[$index] = str_replace('AmenityCategoryWriteRequest', 'AmenityCategoryUpdateRequest', $line);
        $changed++;
    }

    if (
        str_contains($line, 'api_v1_admin_amenities_update_')
        && ! str_contains($line, 'amenity_categories')
        && str_contains($line, 'AmenityWriteRequest')
    ) {
        $lines[$index] = str_replace('AmenityWriteRequest', 'AmenityUpdateRequest', $line);
        $changed++;
    }
}

file_put_contents($path, implode('', $lines));
echo "Updated {$changed} operation line(s).\n";