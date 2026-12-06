<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'ProvinceUpdateRequest', type: 'object', properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'description', schema: new OA\Schema(type: ['string', 'null'])), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
#[OA\Schema(component: 'CityUpdateRequest', type: 'object', properties: [new OA\Property(property: 'province_id', schema: new OA\Schema(type: 'integer', minimum: 1)), new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'description', schema: new OA\Schema(type: ['string', 'null'])), new OA\Property(property: 'short_description', schema: new OA\Schema(type: ['string', 'null'], maxLength: 500)), new OA\Property(property: 'is_featured_homepage', schema: new OA\Schema(type: 'boolean')), new OA\Property(property: 'is_featured_blog', schema: new OA\Schema(type: 'boolean')), new OA\Property(property: 'homepage_sort_order', schema: new OA\Schema(type: 'integer', minimum: 0)), new OA\Property(property: 'blog_sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
#[OA\Schema(component: 'StreetUpdateRequest', type: 'object', properties: [new OA\Property(property: 'city_id', schema: new OA\Schema(type: 'integer', minimum: 1)), new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 180))])]
#[OA\Schema(component: 'HotelTypeUpdateRequest', type: 'object', properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'is_active', schema: new OA\Schema(type: 'boolean')), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
final class ApiRequestUpdateSchemas
{
}