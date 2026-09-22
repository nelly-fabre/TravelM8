<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Service\WeatherService;
use App\Service\GeoNamesService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        LocationRepository $locationRepository,
        WeatherService $weatherService,
        GeoNamesService $geoNamesService
    ): Response {
        // get all locations from the database
        $locations = $locationRepository->findAll();

        // fetch weather and country info for each location
        $destinations = [];
        foreach ($locations as $location) {
            $weather = $weatherService->getCurrentWeather($location->getLocationName());
            $countryInfo = $geoNamesService->getCountryInfo($location->getLocationCountry());

            $destinations[] = [
                'location' => $location,
                'weather' => $weather,
                'countryInfo' => $countryInfo,
            ];
        }

        return $this->render('home/index.html.twig', [
            'destinations' => $destinations,
        ]);
    }
}
