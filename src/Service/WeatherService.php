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

    public function getForecast(float $latitude, float $longitude): ?array
    {
        try {
            $response = $this->httpClient->request('GET', 'https://api.openweathermap.org/data/2.5/forecast', [
                'query' => [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'units' => 'metric',
                    'lang' => 'fr',
                    'appid' => $this->apiKey,
                ],
                'timeout' => 5,
            ]);

            $data = $response->toArray(false);
        } catch (\Throwable) {
            return null;
        }

        if (!isset($data['list'])) {
            return null;
        }

        // Only one entry per day (at 12:00)
        $days = [];
        foreach ($data['list'] as $slot) {
            $date = substr($slot['dt_txt'], 0, 10);
            if (str_contains($slot['dt_txt'], '12:00:00') && !isset($days[$date])) {
                $days[$date] = [
                    'date' => $date,
                    'temperature' => round($slot['main']['temp']),
                    'description' => $slot['weather'][0]['description'] ?? '',
                    'icon' => $slot['weather'][0]['icon'] ?? null,
                ];
            }
        }

        return array_slice(array_values($days), 0, 5);
    }
}
