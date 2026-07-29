<?php

namespace App\Overpass;

use App\Exception\OverpassApiException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class OverpassClient
{
    private const ENDPOINTS = [
        'https://overpass-api.de/api/interpreter',
        'https://overpass.kumi.systems/api/interpreter',
        'https://overpass.private.coffee/api/interpreter',
    ];


    public function __construct(
        private readonly HttpClientInterface $client,

        #[Autowire(service: 'cache.overpass')]
        private readonly CacheInterface $cache,
    ) {
    }


    public function search(string $query): array
    {
        $cacheKey = 'overpass_v1_'.md5($query);

        return $this->cache->get(
            $cacheKey,
            function(ItemInterface $item) use ($query): array {

                // durée de conservation
                $item->expiresAfter(86400);
                dump($query);

                return $this->requestOverpass($query);
            }
        );
    }



    private function requestOverpass(string $query): array
    {
        foreach (self::ENDPOINTS as $endpoint) {
            try {
                $response = $this->client->request(
                    'GET',
                    $endpoint,
                    [
                        'query' => [
                            'data' => $query,
                        ],
                        'timeout' => 15,
                    ]
                );
                $data = $response->toArray();

                if (
                    !isset($data['elements'])
                    || count($data['elements']) === 0
                ) {
                    continue;
                }
                return $data;
            } catch (ExceptionInterface $exception) {
                dump([
                    'endpoint_failed' => $endpoint,
                    'error' => $exception->getMessage(),
                ]);
                continue;
            }
        }
        throw new OverpassApiException(
            'Aucun serveur OpenStreetMap n’a répondu.'
        );
    }
}