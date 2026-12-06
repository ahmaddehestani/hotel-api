<?php

require __DIR__.'/../../../vendor/autoload.php';

$openapi = (new OpenApi\Generator)->generate([
    Symfony\Component\Finder\Finder::create()->in(__DIR__.'/../../../app/OpenApi')->files(),
]);

$schemas = json_decode($openapi->toJson(), true, 512, JSON_THROW_ON_ERROR)['components']['schemas'];

foreach ([
    'AmenityCategoryUpdateRequest',
    'AmenityUpdateRequest',
    'GalleryCategoryUpdateRequest',
    'HotelTypeWriteRequest',
] as $name) {
    echo $name.': '.(array_key_exists($name, $schemas) ? 'yes' : 'no').PHP_EOL;
}