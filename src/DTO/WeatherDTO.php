<?php

namespace App\DTO;

class WeatherDTO
{
    public function __construct(
        private readonly float $temperature,
        private readonly string $condition,
        private readonly float $windSpeed,
        private readonly string $timezone
    ) {
    }

    public function getTemperature(): float
    {
        return $this->temperature;
    }

    public function getCondition(): string
    {
        return $this->condition;
    }

    public function getWindSpeed(): float
    {
        return $this->windSpeed;
    }

    public function getTimezone(): string
    {
        return $this->timezone;
    }
}