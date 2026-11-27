<?php

namespace App\Tests\Controller;

use App\Entity\Role;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdminUserControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get('doctrine.orm.entity_manager');

        $admin = $em->getRepository(User::class)->findOneBy(['userEmail' => 'admin@example.com']);

        if (!$admin) {
            $role = $em->getRepository(Role::class)->findOneBy(['roleName' => 'ROLE_ADMIN']);
            $admin = (new User())
                ->setUserName('Admin')
                ->setUserEmail('admin@example.com')
                ->setRole($role);
            $admin->setUserPassword(static::getContainer()->get('security.user_password_hasher')->hashPassword($admin, 'password'));
            $em->persist($admin);
            $em->flush();
        }

        $client->loginUser($admin);
        $client->request('GET', '/admin/users');

        self::assertResponseIsSuccessful();
    }
}
