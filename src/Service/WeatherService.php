<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherService
{
    private HttpClientInterface $httpClient;
    private string $apiKey;

    public function __construct(HttpClientInterface $httpClient, string $openWeatherApiKey)
    {
        $this->httpClient = $httpClient;
        $this->apiKey = $openWeatherApiKey;
    }

    /**
     * Get current weather for a city.
     */
    public function getCurrentWeather(string $cityName): ?array
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                'https://api.openweathermap.org/data/2.5/weather',
                [
                    'query' => [
                        'q' => $cityName,
                        'units' => 'metric',
                        'lang' => 'fr',
                        'appid' => $this->apiKey,
                    ],
                    'timeout' => 5,
                ]
            );

            $data = $response->toArray();

            return [
                'temperature' => $data['main']['temp'] ?? null,
                'description' => $data['weather'][0]['description'] ?? null,
                'icon' => $data['weather'][0]['icon'] ?? null,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
