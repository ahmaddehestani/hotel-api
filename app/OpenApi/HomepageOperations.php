<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'HomepageData', type: 'object', required: ['banners', 'stories', 'featured_cities', 'featured_hotels', 'latest_articles', 'featured_articles', 'featured_landings', 'faqs', 'seo'], properties: [
    new OA\Property(property: 'banners', schema: new OA\Schema(type: 'array', items: new OA\Schema(ref: '#/components/schemas/PublicPromoBanner'))),
    new OA\Property(property: 'stories', schema: new OA\Schema(type: 'array', items: new OA\Schema(ref: '#/components/schemas/PublicPromoStoryGroup'))),
    new OA\Property(property: 'featured_cities', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'featured_hotels', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'latest_articles', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'featured_articles', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'featured_landings', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'faqs', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'seo', schema: new OA\Schema(type: 'object')),
])]
#[OA\Schema(component: 'ApiSuccessHomepageResource', allOf: [new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'), new OA\Schema(type: 'object', properties: [new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/HomepageData'))])])]
#[OA\Operation(method: 'get', path: '/api/v1/homepage', operationId: 'api_v1_homepage_show_get', summary: 'داده‌های صفحه اصلی', tags: ['Public / Homepage'], responses: [new OA\Response(response: '200', description: 'صفحه اصلی', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiSuccessHomepageResource'))]), new OA\Response(response: '429', description: 'محدودیت درخواست')])]
#[OA\Operation(method: 'head', path: '/api/v1/homepage', operationId: 'api_v1_homepage_show_head', summary: 'داده‌های صفحه اصلی', tags: ['Public / Homepage'], responses: [new OA\Response(response: '200', description: 'بدون بدنه'), new OA\Response(response: '429', description: 'محدودیت درخواست')])]
class HomepageOperations {}