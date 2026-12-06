<?php

namespace App\Enums;

enum SeoStaticPage: string
{
    case Homepage = 'homepage';
    case Contact = 'contact';
    case HotelsIndex = 'hotels_index';
    case ArticlesIndex = 'articles_index';
    case LandingsIndex = 'landings_index';
    case AttractionsIndex = 'attractions_index';
}
