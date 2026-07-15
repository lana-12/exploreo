<?php

namespace App\DTO;

final class CityDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $country,
        public readonly float $latitude,
        public readonly float $longitude,
    ) {
    }
}