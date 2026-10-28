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

        return $this->render('admin/dashboard/index.html.twig', [
            'userCount' => $userCount,
            'tripCount' => $tripCount,
            'stepCount' => $stepCount,
            'averageTripsPerUser' => $averageTripsPerUser,
        ]);
    }
}
