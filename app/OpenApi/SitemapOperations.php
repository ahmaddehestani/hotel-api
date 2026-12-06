<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'SitemapXmlDocument', type: 'string', description: 'بدنهٔ XML سایت‌مپ')]
#[OA\Schema(component: 'RobotsTextDocument', type: 'string', description: 'بدنهٔ robots.txt')]
#[OA\Schema(component: 'ApiSuccessSitemapXmlResource', allOf: [new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'), new OA\Schema(type: 'object', properties: [new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/SitemapXmlDocument'))])])]
#[OA\Schema(component: 'ApiSuccessRobotsTextResource', allOf: [new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'), new OA\Schema(type: 'object', properties: [new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/RobotsTextDocument'))])])]
#[OA\Operation(method: 'get', path: '/sitemap.xml', operationId: 'sitemap_get', summary: 'Sitemap عمومی', responses: [new OA\Response(response: '200', description: 'Sitemap XML', content: [new OA\MediaType(mediaType: 'application/xml', schema: new OA\Schema(ref: '#/components/schemas/SitemapXmlDocument')), new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiSuccessSitemapXmlResource'))]), new OA\Response(response: '429', description: 'Rate limit exceeded.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))]), new OA\Response(response: '503', description: 'دامنه نامعتبر یا سقف sitemap رد شده است')])]
#[OA\Operation(method: 'get', path: '/robots.txt', operationId: 'robots_get', summary: 'Robots عمومی', responses: [new OA\Response(response: '200', description: 'Robots text', content: [new OA\MediaType(mediaType: 'text/plain', schema: new OA\Schema(ref: '#/components/schemas/RobotsTextDocument')), new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiSuccessRobotsTextResource'))]), new OA\Response(response: '429', description: 'Rate limit exceeded.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))]), new OA\Response(response: '503', description: 'دامنه نامعتبر')])]
class SitemapOperations {}