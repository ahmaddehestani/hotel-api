<?php

require __DIR__.'/../../../vendor/autoload.php';

$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$temp = sys_get_temp_dir().'/hotel-openapi-missing-'.uniqid();
config([
    'l5-swagger.defaults.paths.docs' => $temp,
    'l5-swagger.defaults.generate_always' => true,
]);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create('/docs', 'GET'));
$spec = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
$schemas = $spec['components']['schemas'];

$required = [
    'AdminLoginRequest', 'AdminUserCreateRequest', 'AdminUserUpdateRequest',
    'ProvinceWriteRequest', 'ProvinceUpdateRequest', 'CityWriteRequest', 'CityUpdateRequest',
    'StreetWriteRequest', 'StreetUpdateRequest', 'HotelTypeWriteRequest', 'HotelTypeUpdateRequest',
    'AmenityCategoryWriteRequest', 'AmenityCategoryUpdateRequest', 'AmenityWriteRequest', 'AmenityUpdateRequest',
    'GalleryCategoryWriteRequest', 'GalleryCategoryUpdateRequest', 'HotelWriteRequest', 'HotelUpdateRequest',
    'RoomWriteRequest', 'RoomUpdateRequest', 'MealPlanWriteRequest', 'MealPlanUpdateRequest',
    'HotelPolicyWriteRequest', 'HotelPolicyUpdateRequest', 'HotelReviewStoreRequest', 'HotelReviewUpdateRequest', 'GalleryReorderRequest',
    'AttractionWriteRequest', 'AttractionUpdateRequest', 'AttractionCategoryWriteRequest', 'AttractionCategoryUpdateRequest',
    'ArticleCategoryUpdateRequest', 'ArticleUpdateRequest', 'LandingCategoryUpdateRequest', 'LandingUpdateRequest',
    'ChildAgeRangeUpdateRequest',
];

$missing = array_values(array_filter($required, fn (string $name): bool => ! array_key_exists($name, $schemas)));
echo 'Missing ('.count($missing).'): '.implode(', ', $missing).PHP_EOL;