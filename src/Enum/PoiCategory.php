<?php

namespace App\Enum;

enum PoiCategory: string
{
    case RESTAURANT = 'restaurant';
    case MONUMENT = 'monument';
    case PARK = 'park';
    case ATTRACTION = 'attraction';
    case ACCOMMODATION = 'accommodation';
    case SHOP = 'shop';
    case UNKNOWN = 'unknown';
}