<?php

$path = __DIR__.'/../../../app/OpenApi/ApiDocumentation.php';
$content = file_get_contents($path);
$content = preg_replace(
    "/(operationId: 'api_v1_admin_streets_update_patch'.*?schemas\/)StreetWriteRequest/",
    '$1StreetUpdateRequest',
    $content,
    1
);
file_put_contents($path, $content);