<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Shop\Account\Enum\UserRole;
use App\Shop\Service\UserService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function __construct(private readonly UserService $userService)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $usersData = [
            ['email' => 'user1@example.com', 'password' => 'password1', 'roles' => [UserRole::Customer->value]],
            ['email' => 'developers@shop.de', 'password' => 'password1', 'roles' => [UserRole::Customer->value, UserRole::Admin->value]],
        ];

        foreach ($usersData as $data) {
            $user = new User($data['email']);
            $this->userService->setPassword($user, $data['password'], false);

            $user->setRoles($data['roles']);
            $manager->persist($user);
        }

        $manager->flush();
    }
}
