<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\RoleRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]
final class AdminUserController extends AbstractController
{
    #[Route('', name: 'app_admin_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('admin/user/index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, RoleRepository $roleRepository, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $user->setUserName($request->request->getString('userName'));
            $user->setUserEmail($request->request->getString('userEmail'));

            $role = $roleRepository->findOneBy(['roleName' => $request->request->getString('role')]);
            if ($role) {
                $user->setRole($role);
            }

            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur mis à jour.');

            return $this->redirectToRoute('app_admin_user_index');
        }

        return $this->render('admin/user/edit.html.twig', [
            'user' => $user,
            'roles' => $roleRepository->findAll(),
        ]);
    }

    #[Route('/{id}/anonymize', name: 'app_admin_user_anonymize', methods: ['POST'])]
    public function anonymize(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('anonymize-user' . $user->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Token invalide.');
        }

        $id = $user->getId();
        $user->setUserName('Utilisateur supprimé #' . $id);
        $user->setUserEmail('anonyme-' . $id . '@anonyme.invalid');
        $user->setUserPassword(bin2hex(random_bytes(32)));

        $entityManager->flush();
        $this->addFlash('success', 'Utilisateur anonymisé.');

        return $this->redirectToRoute('app_admin_user_index');
    }
}
