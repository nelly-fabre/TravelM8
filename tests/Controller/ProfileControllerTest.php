<?php

namespace App\Tests\Controller;

use App\Entity\Role;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProfileControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get('doctrine.orm.entity_manager');

        $user = $em->getRepository(User::class)->findOneBy(['userEmail' => 'user@example.com']);

        if (!$user) {
            $role = $em->getRepository(Role::class)->findOneBy(['roleName' => 'ROLE_USER']);
            $user = (new User())
                ->setUserName('Utilisateur test')
                ->setUserEmail('user@example.com')
                ->setRole($role);
            $user->setUserPassword(static::getContainer()->get('security.user_password_hasher')->hashPassword($user, 'password'));
            $em->persist($user);
            $em->flush();
        }

        $client->loginUser($user);
        $client->request('GET', '/profil');

        self::assertResponseIsSuccessful();
    }
}
