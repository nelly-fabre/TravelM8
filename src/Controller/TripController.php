<?php

namespace App\Controller;

use App\Entity\Step;
use App\Entity\Trip;
use App\Form\TripType;
use App\Repository\TripRepository;
use App\Service\WeatherService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/trip')]
#[IsGranted('ROLE_USER')]
final class TripController extends AbstractController
{
    #[Route(name: 'app_trip_index', methods: ['GET'])]
    public function index(TripRepository $tripRepository): Response
    {
        $trips = $tripRepository->findBy(['user' => $this->getUser()], ['id' => 'DESC']);

        return $this->render('trip/index.html.twig', [
            'trips' => $trips,
        ]);
    }

    #[Route('/new', name: 'app_trip_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $trip = new Trip();
        $trip->setUser($this->getUser());

        $destination = trim((string) $request->query->get('destination', ''));
        if ($destination !== '' && $request->isMethod('GET')) {
            $trip->setTripName('Voyage à ' . $destination);
        }

        $form = $this->createForm(TripType::class, $trip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($trip);
            $entityManager->flush();

            return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('trip/new.html.twig', [
            'trip' => $trip,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_trip_show', methods: ['GET'])]
    public function show(
        Trip $trip,
        WeatherService $weatherService
    ): Response {
        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot view this trip.');
        }

        // Enrichir les steps avec la météo & Tri des étapes par date de début (la plus proche en premier)
        $steps = $trip->getSteps()->toArray();
        usort($steps, fn(Step $a, Step $b) => $a->getStepStartDate() <=> $b->getStepStartDate());

        $stepsWithWeather = [];
        foreach ($steps as $step) {
            $stepsWithWeather[] = [
                'step' => $step,
                'weather' => $step->getLocation() ? $weatherService->getCurrentWeather($step->getLocation()->getLocationName()) : null,
            ];
        }

        return $this->render('trip/show.html.twig', [
            'trip' => $trip,
            'stepsWithWeather' => $stepsWithWeather,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_trip_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Trip $trip, EntityManagerInterface $entityManager): Response
    {
        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot edit this trip.');
        }

        $form = $this->createForm(TripType::class, $trip);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('trip/edit.html.twig', [
            'trip' => $trip,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_trip_delete', methods: ['POST'])]
    public function delete(Request $request, Trip $trip, EntityManagerInterface $entityManager): Response
    {
        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot delete this trip.');
        }

        if ($this->isCsrfTokenValid('delete' . $trip->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($trip);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_trip_index', [], Response::HTTP_SEE_OTHER);
    }
}
