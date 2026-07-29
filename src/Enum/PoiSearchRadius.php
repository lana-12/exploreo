<?php

namespace App\Config;

use App\Enum\PoiCategory;

final class PoiSearchRadius
{
    private const RADII = [
        PoiCategory::RESTAURANT->value => 2000,
        PoiCategory::MONUMENT->value => 10000,
        PoiCategory::PARK->value => 15000,
        PoiCategory::ATTRACTION->value => 10000,
        PoiCategory::ACCOMMODATION->value => 5000,
        PoiCategory::SHOP->value => 3000,
    ];


    public static function get(PoiCategory $category): int
    {
        return self::RADII[$category->value] ?? 5000;
    }
}