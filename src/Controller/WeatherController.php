<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Service\GeoNamesService;
use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class WeatherController extends AbstractController
{
    #[Route('/meteo', name: 'app_weather', methods: ['GET'])]
    public function index(Request $request, WeatherService $weatherService): Response
    {
        $latitude = $request->query->get('lat');
        $longitude = $request->query->get('lon');
        $city = $request->query->get('city');

        $forecast = null;
        if ($latitude !== null && $longitude !== null) {
            $forecast = $weatherService->getForecast((float) $latitude, (float) $longitude);
        }

        return $this->render('weather/index.html.twig', [
            'city' => $city,
            'forecast' => $forecast,
        ]);
    }
}
