<?php

namespace App\Service;

use App\DTO\CityDTO;
use App\Exception\GeoLocationApiException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class GeoLocationService
{
    public function __construct(
        private readonly HttpClientInterface $client,
    ) {
    }

    /**
     * Recherche une destination.
     *
     * Plusieurs résultats peuvent être retournés
     * car un même nom peut correspondre à plusieurs lieux.
     *
     * @return CityDTO[]
     */
    public function search(string $city): array
    {
        try {
            $response = $this->client->request(
                'GET',
                'https://nominatim.openstreetmap.org/search',
                [
                    'query' => [
                        'q' => $city,
                        'format' => 'json',
                        'limit' => 10,
                        'addressdetails' => 1,
                    ],
                ]
            );

            if ($response->getStatusCode() !== 200) {
                throw new GeoLocationApiException();
            }

            $data = $response->toArray(false);
        } catch (ExceptionInterface $e) {
            throw new GeoLocationApiException(
                previous: $e
            );
        }
        $cities = [];
        $existingCities  = [];
        foreach ($data as $result) {
            $country = $result['address']['country'] ?? 'Pays inconnu';
            $state = $result['address']['state'] ?? null;
            $cityKey = strtolower(
                ($result['name'] ?? '') 
                . '_' 
                . $country 
                . '_' 
                . ($state ?? '')
            );
            if (isset($existingCities[$cityKey])) {
                continue;
            }
            $existingCities[$cityKey] = true;
            $cities[] = $this->createCityDTO([
                'name' => $result['name'] ?? '',
                'displayName' => $result['display_name'] ?? '',
                'country' => $result['address']['country'] ?? 'Pays inconnu',
                'state' => $result['address']['state'] ?? null,
                'postcode' => $result['address']['postcode'] ?? null,
                'latitude' => (float) $result['lat'],
                'longitude' => (float) $result['lon'],
            ]);
        }

        return $cities;
    }

    /**
     * Construit un DTO représentant une destination.
     */
    public function createCityDTO(array $data): CityDTO
    {
        return new CityDTO(
            $data['name'],
            $data['displayName'],
            $data['country'],
            $data['state'] ?? null,
            $data['postcode'] ?? null,
            (float) $data['latitude'],
            (float) $data['longitude'],
        );
    }
}