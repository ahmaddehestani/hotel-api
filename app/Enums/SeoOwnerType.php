<?php

namespace App\Enums;

enum SeoOwnerType: string
{
    case Hotel = 'hotel';
    case Article = 'article';
    case Landing = 'landing';
    case Attraction = 'attraction';
    case City = 'city';
    case Province = 'province';
    case StaticPage = 'static_page';
}
