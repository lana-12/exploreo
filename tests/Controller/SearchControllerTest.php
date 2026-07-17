<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SearchControllerTest extends WebTestCase
{
    public function testDestinationPageIsAccessible(): void
    {
        $client = static::createClient();

        $client->request(
            'GET',
            '/explore/Montpellier'
        );

        self::assertResponseIsSuccessful();
    }

    public function testDestinationPageContainsMapData(): void
    {
        $client = static::createClient();

        $crawler = $client->request(
            'GET',
            '/explore/Montpellier'
        );

        self::assertResponseIsSuccessful();

        $map = $crawler->filter('#destination-map');

        self::assertCount(1, $map);

        self::assertTrue(
            $map->attr('data-latitude') !== null
        );

        self::assertTrue(
            $map->attr('data-longitude') !== null
        );
    }

    public function testUnknownDestinationRedirectsToHome(): void
    {
        $client = static::createClient();

        $mockGeoLocationService = $this->createMock(
            \App\Service\GeoLocationService::class
        );

        $mockGeoLocationService
            ->method('search')
            ->willReturn(null);


        static::getContainer()->set(
            \App\Service\GeoLocationService::class,
            $mockGeoLocationService
        );


        $client->request(
            'GET',
            '/explore/ville-inconnue'
        );


        self::assertResponseRedirects('/');
    }

    public function testDestinationPageDisplaysWeather(): void
    {
        $client = static::createClient();


        $mockWeatherService = $this->createMock(
            \App\Service\WeatherService::class
        );


        $weatherDTO = new \App\DTO\WeatherDTO(
            24.5,
            'Ensoleillé',
            12.3,
            'Europe/Paris'
        );


        $mockWeatherService
            ->method('getWeather')
            ->willReturn($weatherDTO);


        static::getContainer()->set(
            \App\Service\WeatherService::class,
            $mockWeatherService
        );


        $crawler = $client->request(
            'GET',
            '/explore/Montpellier'
        );


        self::assertResponseIsSuccessful();


        self::assertStringContainsString(
            '24.5',
            $crawler->filter('body')->text()
        );


        self::assertStringContainsString(
            'Ensoleillé',
            $crawler->filter('body')->text()
        );
    }
    
}