<?php

namespace App\Mapper;

use App\DTO\WeatherDTO;

class WeatherMapper
{
    public function map(array $data): WeatherDTO
    {
        return new WeatherDTO(
            temperature: $data['current_weather']['temperature'],
            condition: $this->getCondition(
                $data['current_weather']['weathercode']
            ),
            windSpeed: $data['current_weather']['windspeed'],
            timezone: $data['timezone']
        );
    }
    private function getCondition(int $code): string
    {
        return match ($code) {
            0 => '☀️ Ensoleillé',
            1, 2 => '🌤️ Partiellement nuageux',
            3 => '☁️ Couvert',
            45, 48 => '🌫️ Brouillard',
            51, 53, 55 => '🌦️ Bruine',
            61, 63, 65 => '🌧️ Pluie',
            71, 73, 75 => '❄️ Neige',
            95 => '⛈️ Orage',
            default => 'Conditions inconnues',
        };
    }
}