<?php

namespace App\Service;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class DestinationImageService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private CacheInterface $cache,
        private string $pixabayApiKey,
    ) {}

    /**
     * Returns an image URL for a city, or null if nothing is found.
     * The result is cached for 30 days, so each city is requested only once.
     */
    public function getImageUrl(string $cityName): ?string
    {
        return $this->cache->get('destination_image_' . md5($cityName), function (ItemInterface $item) use ($cityName) {
            $item->expiresAfter(60 * 60 * 24 * 30);

            try {
                $response = $this->httpClient->request('GET', 'https://pixabay.com/api/', [
                    'query' => [
                        'key' => $this->pixabayApiKey,
                        'q' => $cityName . ' city',
                        'image_type' => 'photo',
                        'orientation' => 'horizontal',
                        'per_page' => 3,
                        'safesearch' => 'true',
                    ],
                    'timeout' => 5,
                ]);

                $data = $response->toArray(false);
            } catch (\Throwable) {
                return null;
            }

            return $data['hits'][0]['webformatURL'] ?? null;
        });
    }
}
