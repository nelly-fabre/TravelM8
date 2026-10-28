<?php

namespace App\Controller;

use App\Repository\StepRepository;
use App\Repository\TripRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class AdminDashboardController extends AbstractController
{
    #[Route('', name: 'app_admin_dashboard', methods: ['GET'])]
    public function index(UserRepository $userRepository, TripRepository $tripRepository, StepRepository $stepRepository): Response
    {
        $userCount = $userRepository->count([]);
        $tripCount = $tripRepository->count([]);
        $stepCount = $stepRepository->count([]);

        $averageTripsPerUser = $userCount > 0 ? round($tripCount / $userCount, 1) : 0;

        $userDates = array_map(
            fn(array $row) => new \DateTimeImmutable($row['createdAt']),
            $userRepository->createQueryBuilder('u')->select('u.createdAt')->getQuery()->getScalarResult()
        );
        $tripDates = array_map(
            fn(array $row) => new \DateTimeImmutable($row['createdAt']),
            $tripRepository->createQueryBuilder('t')->select('t.createdAt')->getQuery()->getScalarResult()
        );

        $usersByMonth = $this->countByMonth($userDates);
        $tripsByMonth = $this->countByMonth($tripDates);

        $topCities = $stepRepository->createQueryBuilder('s')
            ->select('l.locationName AS name, l.locationCountry AS country, COUNT(s.id) AS total')
            ->join('s.location', 'l')
            ->groupBy('l.id')
            ->orderBy('total', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getArrayResult();

        return $this->render('admin/dashboard/index.html.twig', [
            'userCount' => $userCount,
            'tripCount' => $tripCount,
            'stepCount' => $stepCount,
            'averageTripsPerUser' => $averageTripsPerUser,
            'userLabels' => array_keys($usersByMonth),
            'userValues' => array_values($usersByMonth),
            'tripLabels' => array_keys($tripsByMonth),
            'tripValues' => array_values($tripsByMonth),
            'topCities' => $topCities,
        ]);
    }

    private function countByMonth(array $dates): array
    {
        $counts = [];
        foreach ($dates as $date) {
            $key = $date->format('Y-m');
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }
        ksort($counts);

        return $counts;
    }
}
