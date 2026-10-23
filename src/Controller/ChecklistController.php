<?php

namespace App\Controller;

use App\Entity\ChecklistItem;
use App\Entity\Trip;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChecklistController extends AbstractController
{
    #[Route('/trip/{id}/checklist/new', name: 'app_checklist_new', methods: ['POST'])]
    public function new(Request $request, Trip $trip, EntityManagerInterface $entityManager): Response
    {
        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier ce voyage.');
        }

        $label = trim((string) $request->request->get('label', ''));

        if ($label === '') {
            return $request->isXmlHttpRequest()
                ? $this->json(['error' => 'Libellé vide'], Response::HTTP_UNPROCESSABLE_ENTITY)
                : $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        $item = new ChecklistItem();
        $item->setChecklistItemLabel($label);
        $item->setTrip($trip);
        $entityManager->persist($item);
        $entityManager->flush();

        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'id' => $item->getId(),
                'label' => $item->getChecklistItemLabel(),
                'done' => $item->isChecklistItemDone(),
                'toggleUrl' => $this->generateUrl('app_checklist_toggle', ['id' => $item->getId()]),
                'deleteUrl' => $this->generateUrl('app_checklist_delete', ['id' => $item->getId()]),
                'toggleToken' => $this->container->get('security.csrf.token_manager')->getToken('toggle-checklist' . $item->getId())->getValue(),
                'deleteToken' => $this->container->get('security.csrf.token_manager')->getToken('delete-checklist' . $item->getId())->getValue(),
            ]);
        }

        return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/checklist/{id}/toggle', name: 'app_checklist_toggle', methods: ['POST'])]
    public function toggle(Request $request, ChecklistItem $item, EntityManagerInterface $entityManager): Response
    {
        $trip = $item->getTrip();

        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier cet élément.');
        }

        if (!$this->isCsrfTokenValid('toggle-checklist' . $item->getId(), $request->getPayload()->getString('_token'))) {
            return $this->json(['error' => 'Invalid token'], Response::HTTP_FORBIDDEN);
        }

        $item->setChecklistItemDone(!$item->isChecklistItemDone());
        $entityManager->flush();

        if ($request->isXmlHttpRequest()) {
            return $this->json(['done' => $item->isChecklistItemDone()]);
        }

        return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/checklist/{id}/delete', name: 'app_checklist_delete', methods: ['POST'])]
    public function delete(Request $request, ChecklistItem $item, EntityManagerInterface $entityManager): Response
    {
        $trip = $item->getTrip();

        if ($trip->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot delete this item.');
        }

        if (!$this->isCsrfTokenValid('delete-checklist' . $item->getId(), $request->getPayload()->getString('_token'))) {
            return $request->isXmlHttpRequest()
                ? $this->json(['error' => 'Invalid token'], Response::HTTP_FORBIDDEN)
                : $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
        }

        $entityManager->remove($item);
        $entityManager->flush();

        if ($request->isXmlHttpRequest()) {
            return $this->json(['deleted' => true]);
        }

        return $this->redirectToRoute('app_trip_show', ['id' => $trip->getId()], Response::HTTP_SEE_OTHER);
    }
}
