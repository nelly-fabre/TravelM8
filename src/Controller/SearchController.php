<?php

namespace App\Controller;

use App\Service\GeoNamesService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/search/cities', name: 'app_search_cities', methods: ['GET'])]
    public function cities(Request $request, GeoNamesService $geoNamesService): JsonResponse
    {
        $query = trim((string) $request->query->get('q', ''));

        return $this->json($geoNamesService->searchCities($query));
    }
}
