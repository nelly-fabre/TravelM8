<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Repository\TripRepository;
use App\Service\DestinationImageService;
use App\Service\GeoNamesService;
use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        LocationRepository $locationRepository,
        TripRepository $tripRepository,
        WeatherService $weatherService,
        GeoNamesService $geoNamesService,
        DestinationImageService $imageService
    ): Response {
        // Get all locations
        $allLocations = $locationRepository->findAll();

        // Shuffle randomly and take 4
        shuffle($allLocations);
        $randomLocations = array_slice($allLocations, 0, 4);

        // Enrich with weather and country information
        $destinations = [];
        foreach ($randomLocations as $location) {
            $destinations[] = [
                'location' => $location,
                'weather' => $weatherService->getCurrentWeather($location->getLocationName()),
                'country_info' => $geoNamesService->getCountryInfo($location->getLocationCountry()),
                'image' => $imageService->getImageUrl($location->getLocationName()),
            ];
        }

        $nextTrip = null;
        if ($this->getUser()) {
            $nextTrip = $this->getUser() ? $tripRepository->findNextTrip($this->getUser()) : null;
            if (!empty($trips)) {
                $nextTrip = $trips[0];
            }
        }

        return $this->render('home/index.html.twig', [
            'destinations' => $destinations,
            'nextTrip' => $nextTrip,
        ]);
    }
}
