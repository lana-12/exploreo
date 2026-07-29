<?php

namespace App\Overpass;

use App\Config\PoiSearchRadius;
use App\Enum\PoiCategory;

final class OverpassQueryBuilder
{
    private const RESTAURANT_OSM_TAGS = [
        ['amenity', 'restaurant'],
        ['amenity', 'cafe'],
        ['amenity', 'fast_food'],
        ['amenity', 'bar'],
        ['amenity', 'pub'],
        ['amenity', 'ice_cream'],
        ['amenity', 'food_court'],
        ['amenity', 'biergarten'],
    ];

    private const MONUMENT_OSM_TAGS = [
        ['historic', 'castle'],
        ['historic', 'monument'],
        ['historic', 'memorial'],
        ['historic', 'ruins'],

        ['tourism', 'museum'],
        ['tourism', 'art_gallery'],
    ];

    private const PARK_OSM_TAGS = [
        ['leisure', 'park'],
        ['leisure', 'garden'],
        ['boundary', 'national_park'],
        ['leisure', 'nature_reserve'],
    ];
    private const ATTRACTION_OSM_TAGS = [
        ['tourism', 'attraction'],
        ['tourism', 'viewpoint'],
        ['tourism', 'theme_park'],
        ['tourism', 'zoo'],
        ['tourism', 'aquarium'],
    ];

    public function buildRestaurantQuery(float $latitude,float $longitude): string 
    {
        return $this->build(
            PoiCategory::RESTAURANT,
            self::RESTAURANT_OSM_TAGS,
            $latitude,
            $longitude
        );
    }

    public function buildMonumentQuery(float $latitude,float $longitude,): string 
    {
        return $this->build(
            PoiCategory::MONUMENT,
            self::MONUMENT_OSM_TAGS,
            $latitude,
            $longitude
        );
    }

    public function buildParkQuery(float $latitude,float $longitude,): string 
    {
        return $this->build(
            PoiCategory::PARK,
            self::PARK_OSM_TAGS,
            $latitude,
            $longitude
        );
    }

    public function buildAttractionQuery(float $latitude,float $longitude,): string 
    {
        return $this->build(
            PoiCategory::ATTRACTION,
            self::ATTRACTION_OSM_TAGS,
            $latitude,
            $longitude
        );
    }

    private function build(PoiCategory $category,array $osmTags,float $latitude,float $longitude,): string 
    {
        return $this->buildQuery(
            $osmTags,
            PoiSearchRadius::get($category),
            $latitude,
            $longitude
        );
    }

    private function buildQuery(array $osmTags,int $radius,float $latitude,float $longitude,): string 
    {
        $query = <<<OVERPASS
[out:json][timeout:25];
(
OVERPASS;

        foreach ($osmTags as [$key, $value]) {
            $query .= <<<OVERPASS

    node["{$key}"="{$value}"](around:$radius,$latitude,$longitude);
    way["{$key}"="{$value}"](around:$radius,$latitude,$longitude);
    relation["{$key}"="{$value}"](around:$radius,$latitude,$longitude);
OVERPASS;
        }

        $query .= <<<OVERPASS

);
out center;
OVERPASS;

        return $query;
    }
}