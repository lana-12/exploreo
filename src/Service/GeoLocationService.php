<?php

namespace App\Service;


use App\DTO\CityDTO;
use App\Exception\ApiException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeoLocationService
{
    public function __construct(
        private HttpClientInterface $client
    ){}

    public function search(string $city )
    : ?CityDTO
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
                    ]
                ]
            );
            $data = $response->toArray();
        } catch (ExceptionInterface $e) {
            throw new ApiException(
                'Impossible de contacter le service de localisation.',
                0,
                $e
            );
        }

        // Aucun résultat trouvé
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
