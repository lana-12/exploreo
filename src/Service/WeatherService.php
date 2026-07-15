<?php

namespace App\Service;

use App\DTO\WeatherDTO;
use App\Mapper\WeatherMapper;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherService
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly WeatherMapper $weatherMapper
    ) {
    }
    
    public function getWeather(
        float $latitude,
        float $longitude
    )
    : ?WeatherDTO 
    {
        $response = $this->httpClient->request(
            'GET',
            'https://api.open-meteo.com/v1/forecast',
            [
                'query' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current_weather' => true,
                    'timezone' => 'Europe/Paris',
                ],
            ]
        );
        $data = $response->toArray();
        return $this->weatherMapper->map($data);
    }
}