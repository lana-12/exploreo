<?php

namespace App\Mapper;

use App\DTO\PointOfInterestDTO;
use App\DTO\PostalAddressDTO;
use App\Enum\PoiCategory;

final class PointOfInterestMapper
{
    public function map(array $data): PointOfInterestDTO
    {
        return new PointOfInterestDTO(
            name: $data['name'] ?? 'Lieu inconnu',
            category: $this->mapCategory($data),
            latitude: (float) $data['lat'],
            longitude: (float) $data['lon'],
            address: $this->mapAddress($data),
            phone: $data['phone'] ?? null,
            websites: $this->mapWebsites($data),
            cuisines: $this->mapCuisines($data),
        );
    }

    private function mapAddress(array $data): PostalAddressDTO
    {
        return new PostalAddressDTO(
            streetNumber: $data['addr:housenumber'] ?? null,
            street: $data['addr:street'] ?? null,
            zipCode: $data['addr:postcode'] ?? null,
            city: $data['addr:city'] ?? null,
            formattedAddress: $this->formatAddress($data),
        );
    }

    private function mapCuisines(array $data): ?array
    {
        if (empty($data['cuisine'])) {
            return null;
        }

        return array_map(
            'trim',
            explode(';', $data['cuisine'])
        );
    }

    private function mapCategory(array $data): PoiCategory
    {
        if (
            in_array(
                $data['amenity'] ?? null,
                ['restaurant', 'fast_food', 'cafe', 'bar'],
                true
            )
        ) {
            return PoiCategory::RESTAURANT;
        }
        if (
            in_array(
                $data['tourism'] ?? null,
                ['museum', 'attraction', 'viewpoint'],
                true
            )
        ) {
            return PoiCategory::MONUMENT;
        }
        if (
            in_array(
                $data['historic'] ?? null,
                ['castle', 'monument', 'memorial', 'ruins'],
                true
            )
        ) {
            return PoiCategory::MONUMENT;
        }
        if (($data['leisure'] ?? null) === 'park') {
            return PoiCategory::PARK;
        }
        if (
            in_array(
                $data['tourism'] ?? null,
                ['hotel', 'guest_house', 'hostel', 'camp_site'],
                true
            )
        ) {
            return PoiCategory::ACCOMMODATION;
        }
        if (($data['shop'] ?? null) !== null) {
            return PoiCategory::SHOP;
        }
        return PoiCategory::UNKNOWN;
    }

    private function mapWebsites(array $data): ?array
    {
        $websites = [];

        foreach (
            [
                'website',
                'contact:website',
                'url',
                'facebook',
                'instagram'
            ] as $key
        ) {
            if (!empty($data[$key])) {
                $websites[] = $data[$key];
            }
        }

        return empty($websites)
            ? null
            : array_values(array_unique($websites));
    }

    private function formatAddress(array $data): ?string
    {
        $parts = [];

        if (!empty($data['addr:housenumber']) && !empty($data['addr:street'])) {
            $parts[] = $data['addr:housenumber'].' '.$data['addr:street'];
        } elseif (!empty($data['addr:street'])) {
            $parts[] = $data['addr:street'];
        }

        if (!empty($data['addr:postcode']) && !empty($data['addr:city'])) {
            $parts[] = $data['addr:postcode'].' '.$data['addr:city'];
        } elseif (!empty($data['addr:city'])) {
            $parts[] = $data['addr:city'];
        }

        return empty($parts) ? null : implode(', ', $parts);
    }

}