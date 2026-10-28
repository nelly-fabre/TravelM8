<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Logout\LogoutUrlGenerator;

#[Route('/profil')]
#[IsGranted('ROLE_USER')]
final class ProfileController extends AbstractController
{
    #[Route('', name: 'app_profile', methods: ['GET', 'POST'])]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('profile-update', $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException('Token invalide.');
            }

            $userName = trim($request->request->getString('userName'));
            $userEmail = trim($request->request->getString('userEmail'));

            if ($userName !== '' && filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
                $user->setUserName($userName);
                $user->setUserEmail($userEmail);
                $entityManager->flush();
                $this->addFlash('success', 'Vos informations ont été mises à jour.');

                return $this->redirectToRoute('app_profile');
            }

            $this->addFlash('danger', 'Nom ou adresse e-mail invalide.');
        }

        return $this->render('profile/index.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/supprimer', name: 'app_profile_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('profile-delete', $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Token invalide.');
        }

        /** @var User $user */
        $user = $this->getUser();
        $id = $user->getId();

        // Soft delete 
        // only anonymize the user data instead of deleting the record
        $user->setUserName('Utilisateur supprimé #' . $id);
        $user->setUserEmail('anonyme-' . $id . '@anonyme.invalid');
        $user->setUserPassword(bin2hex(random_bytes(32)));

        $entityManager->flush();

        // Déconnect the user after deletion
        $this->container->get('security.token_storage')->setToken(null);
        $request->getSession()->invalidate();

        return $this->redirectToRoute('app_home');
    }
}
