<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'GalleryCategoryUpdateRequest', type: 'object', properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0, maximum: 65535))])]
#[OA\Schema(component: 'GalleryMediaCategoryUpdateRequest', type: 'object', required: ['gallery_category_id'], properties: [new OA\Property(property: 'gallery_category_id', schema: new OA\Schema(type: ['integer', 'null'], minimum: 1, description: 'Null clears category assignment.'))])]
final class ApiRequestUpdateSchemasPart2
{
}