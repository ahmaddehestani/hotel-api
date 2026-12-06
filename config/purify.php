<?php

use Stevebauman\Purify\Definitions\Html5Definition;

return [
    'default' => 'landing',
    'configs' => [
        'landing' => [
            'Core.Encoding' => 'UTF-8',
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,br,h2,h3,h4,h5,h6,ul,ol,li,strong,b,em,i,u,blockquote,a[href|title],img[src|alt|width|height]',
            'HTML.ForbiddenElements' => 'script,style,iframe,object,embed,form',
            'CSS.AllowedProperties' => [],
            'URI.AllowedSchemes' => ['http' => true, 'https' => true, 'mailto' => true],
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => false,
        ],
        'article' => [
            'Core.Encoding' => 'UTF-8',
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,br,h2,h3,h4,h5,h6,ul,ol,li,strong,b,em,i,u,blockquote,a[href|title],img[src|alt|width|height]',
            'HTML.ForbiddenElements' => 'script,style,iframe,object,embed,form',
            'CSS.AllowedProperties' => [],
            'URI.AllowedSchemes' => ['http' => true, 'https' => true, 'mailto' => true],
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => false,
        ],
    ],
    'definitions' => Html5Definition::class,
    'css-definitions' => null,
    'serializer' => [
        'driver' => env('CACHE_STORE', env('CACHE_DRIVER', 'file')),
        'cache' => Stevebauman\Purify\Cache\CacheDefinitionCache::class,
    ],
];
