<?php

namespace App\Service;

use App\DTO\PointOfInterestDTO;
use App\Exception\OverpassApiException;
use App\Mapper\PointOfInterestMapper;
use App\Overpass\OverpassClient;
use App\Overpass\OverpassQueryBuilder;

final class PointOfInterestService
{
    private const MAX_RESULTS = 50;

    public function __construct(
        private readonly OverpassClient $overpassClient,
        private readonly PointOfInterestMapper $mapper,
        private readonly OverpassQueryBuilder $queryBuilder,
    ) {
    }

    /**
     * Récupère les points d'intérêt principaux pour découvrir une destination.
     *
     * @return array<string, PointOfInterestDTO[]>
     */
    public function getDiscoveryCategories(float $latitude,float $longitude): array 
    {
        return [
            'monuments' => $this->getMonuments(
                $latitude,
                $longitude
            ),

            'parks' => $this->getParks(
                $latitude,
                $longitude
            ),

            'attractions' => $this->getAttractions(
                $latitude,
                $longitude
            ),
        ];
    }


    /**
     * Récupère l'ensemble des points d'intérêt d'une destination.
     *
     * Chaque catégorie est chargée séparément afin de pouvoir
     * gérer indépendamment les recherches Overpass.
     *
     * @return array<string, PointOfInterestDTO[]>
     */
    public function getAllCategories(float $latitude,float $longitude): array 
    {
        return [
            'restaurants' => $this->getRestaurants(
                $latitude,
                $longitude
            ),

            'monuments' => $this->getMonuments(
                $latitude,
                $longitude
            ),

            'parks' => $this->getParks(
                $latitude,
                $longitude
            ),

            'attractions' => $this->getAttractions(
                $latitude,
                $longitude
            ),
        ];
    }

    /**
     * Récupère les restaurants autour d'une position géographique.
     * @return PointOfInterestDTO[]
     */
    public function getRestaurants(float $latitude, float $longitude): array 
    {
        return $this->searchCategory(
            $this->queryBuilder->buildRestaurantQuery(
                $latitude,
                $longitude
            )
        );
    }

    /**
     * Récupère les momuments autour d'une position géographique.
     * @return PointOfInterestDTO[]
     */
    public function getMonuments(float $latitude, float $longitude): array 
    {
        return $this->searchCategory(
            $this->queryBuilder->buildMonumentQuery(
                $latitude,
                $longitude
            )
        );
    }

    /**
     * Récupère les parks autour d'une position géographique.
     * @return PointOfInterestDTO[]
     */
    public function getParks(float $latitude,float $longitude,): array 
    {
        return $this->searchCategory(
            $this->queryBuilder->buildParkQuery(
                $latitude,
                $longitude
            )
        );
    }

    /**
     * Récupère les Attractions autour d'une position géographique.
     * @return PointOfInterestDTO[]
     */
    public function getAttractions(float $latitude,float $longitude): array 
    {
        return $this->searchCategory(
            $this->queryBuilder->buildAttractionQuery(
                $latitude,
                $longitude
            )
        );
    }

    /**
     * @return PointOfInterestDTO[]
     */
    private function searchCategory(string $query): array
    {
        try {
            $data = $this->overpassClient->search($query);
        } catch (OverpassApiException) {
            // TODO logger plus tard
            return [];
        }
        $pointsOfInterest = [];
        foreach ($data['elements'] ?? [] as $element) {
            if ($this->hasReachedMaxResults($pointsOfInterest)) {
                break;
            }
            $normalized = $this->normalizeOverpassElement($element);
            if (!isset($normalized['name'])) {
                continue;
            }
            $pointsOfInterest[] = $this->mapper->map($normalized);
        }
        return $pointsOfInterest;
    }



    private function normalizeOverpassElement(array $element): array
    {
        return array_merge(
            $element['tags'] ?? [],
            [
                'lat' => $element['lat']
                    ?? $element['center']['lat']
                    ?? 0,

                'lon' => $element['lon']
                    ?? $element['center']['lon']
                    ?? 0,
            ]
        );
    }

    private function hasReachedMaxResults(array $pointsOfInterest): bool
    {
        return count($pointsOfInterest) >= self::MAX_RESULTS;
    }

}