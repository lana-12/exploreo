<?php

namespace App\Service;

use App\DTO\CityDTO;
use App\Exception\GeoLocationApiException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeoLocationService
{
    public function __construct(
        private HttpClientInterface $client
    ) {
    }
    public function search(string $city): ?CityDTO
    {
        try {
            $response = $this->client->request(
                'GET',
                'https://nominatim.openstreetmap.org/search',
                [
                    'query' => [
                        'q' => $city,
                        'format' => 'json',
                        'limit' => 1,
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
        /*
         * Aucune ville correspondante.
         */
        if (empty($data)) {
            return null;
        }
        $result = $data[0];
        return new CityDTO(
            $result['name'] ?? $result['display_name'],
            $result['address']['country'] ?? 'Pays inconnu',
            (float) $result['lat'],
            (float) $result['lon']
        );
    }
}