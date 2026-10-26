<?php

namespace App\Controller;

use App\Entity\Location;
use App\Entity\Step;
use App\Entity\Trip;
use App\Form\StepType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StepController extends AbstractController

{
    #[Route('/trip/{id}/step/new', name: 'app_step_new', methods: ['GET', 'POST'])]
    public function new(Request $request, Trip $trip, EntityManagerInterface $entityManager): Response
    {
        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot edit this trip.');
        }

        $step = new Step();
        $step->setTrip($trip);

        $form = $this->createForm(StepType::class, $step);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $name = $form->get('locationName')->getData();
            $country = $form->get('locationCountry')->getData() ?? '';

            $location = $entityManager->getRepository(Location::class)->findOneBy([
                'locationName' => $name,
                'locationCountry' => $country,
            ]);

            if (!$location) {
                $location = new Location();
                $location->setLocationName($name);
                $location->setLocationCountry($country);
                $location->setLocationLatitude(0.0);
                $location->setLocationLongitude(0.0);
                $entityManager->persist($location);
            }

            $latitude = (float) $form->get('locationLatitude')->getData();
            $longitude = (float) $form->get('locationLongitude')->getData();

            if ($latitude !== 0.0 || $longitude !== 0.0) {
                $location->setLocationLatitude($latitude);
                $location->setLocationLongitude($longitude);
            }

            $step->setLocation($location);
            $entityManager->persist($step);
            $entityManager->flush();

            return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('step/new.html.twig', [
            'trip' => $trip,
            'form' => $form,
        ]);
    }

    #[Route('/step/{id}/edit', name: 'app_step_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Step $step, EntityManagerInterface $entityManager): Response
    {
        $trip = $step->getTrip();

        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot edit this step.');
        }

        $form = $this->createForm(StepType::class, $step);

        // Pré-remplir la destination (champs non mappés)
        if (!$form->isSubmitted()) {
            $form->get('locationName')->setData($step->getLocation()?->getLocationName());
            $form->get('locationCountry')->setData($step->getLocation()?->getLocationCountry());
        }

        $form->get('locationLatitude')->setData($step->getLocation()?->getLocationLatitude());
        $form->get('locationLongitude')->setData($step->getLocation()?->getLocationLongitude());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $name = $form->get('locationName')->getData();
            $country = $form->get('locationCountry')->getData() ?? '';

            $location = $entityManager->getRepository(Location::class)->findOneBy([
                'locationName' => $name,
                'locationCountry' => $country,
            ]);

            if (!$location) {
                $location = new Location();
                $location->setLocationName($name);
                $location->setLocationCountry($country);
                $location->setLocationLatitude(0.0);
                $location->setLocationLongitude(0);
                $entityManager->persist($location);
            }

            $latitude = (float) $form->get('locationLatitude')->getData();
            $longitude = (float) $form->get('locationLongitude')->getData();

            if ($latitude !== 0.0 || $longitude !== 0.0) {
                $location->setLocationLatitude($latitude);
                $location->setLocationLongitude($longitude);
            }

            $step->setLocation($location);
            $entityManager->flush();

            return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('step/new.html.twig', [
            'trip' => $trip,
            'form' => $form,
            'step' => $step,
        ]);
    }

    #[Route('/step/{id}/delete', name: 'app_step_delete', methods: ['POST'])]
    public function delete(Request $request, Step $step, EntityManagerInterface $entityManager): Response
    {
        $trip = $step->getTrip();

        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot delete this step.');
        }

        if ($this->isCsrfTokenValid('delete-step' . $step->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($step);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
    }
}
