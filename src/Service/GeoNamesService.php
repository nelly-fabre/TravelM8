<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeoNamesService
{
    private HttpClientInterface $httpClient;
    private string $username;

    public function __construct(HttpClientInterface $httpClient, string $geoNamesUsername)
    {
        $this->httpClient = $httpClient;
        $this->username = $geoNamesUsername;
    }

    /**
     * Get country info by country name.
     */
    public function getCountryInfo(string $countryName): ?array
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                'http://api.geonames.org/searchJSON',
                [
                    'query' => [
                        'q' => $countryName,
                        'featureClass' => 'A',
                        'featureCode' => 'PCLI',
                        'maxRows' => 1,
                        'username' => $this->username,
                    ],
                    'timeout' => 5,
                ]
            );

            $data = $response->toArray();

            if (empty($data['geonames'][0])) {
                return null;
            }

            $country = $data['geonames'][0];

            return [
                'name' => $country['name'] ?? null,
                'capital' => $country['capital'] ?? null,
                'population' => $country['population'] ?? null,
                'countryCode' => $country['countryCode'] ?? null,
                'flagUrl' => 'https://flagcdn.com/w320/' . strtolower($country['countryCode'] ?? '') . '.png',
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
