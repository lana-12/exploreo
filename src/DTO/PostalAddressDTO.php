<?php

namespace App\DTO;

final class PostalAddressDTO
{
    public function __construct(
        public readonly ?string $streetNumber,
        public readonly ?string $street,
        public readonly ?string $zipCode,
        public readonly ?string $city,
        public readonly ?string $formattedAddress,
    ) {
    }
}