<?php

namespace App\DTO;

use App\Enum\PoiCategory;

final class PointOfInterestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly PoiCategory $category,
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?PostalAddressDTO $address,
        public readonly ?string $phone,

        /**
         * @var list<string>|null
         */
        public readonly ?array $websites,

        /** @var list<string>|null */        
        public readonly ?array $cuisines,

    ) {
    }
}