<?php

namespace App\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/meteo', name: 'app_weather', methods: ['GET'])]
    public function index(Request $request, WeatherService $weatherService): Response
    {
        $latitude = $request->query->get('lat');
        $longitude = $request->query->get('lon');
        $city = $request->query->get('city');

        $forecast = null;
        if (is_numeric($latitude) && is_numeric($longitude)) {
            $forecast = $weatherService->getForecast((float) $latitude, (float) $longitude);
        }

        return $this->render('weather/index.html.twig', [
            'city' => $city,
            'forecast' => $forecast,
        ]);
    }
}
