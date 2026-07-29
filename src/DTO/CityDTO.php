<?php

namespace App\DTO;

final class CityDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $displayName,
        public readonly string $country,
        public readonly ?string $state,
        public readonly ?string $postcode,
        public readonly float $latitude,
        public readonly float $longitude,
    ) {
    }
}