<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use App\Account\Enum\UserRole;
use App\Entity\ValueObject\Money;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class UserFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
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
            $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
            $user->setHashedPassword($hashedPassword);
            $user->setRoles($data['roles']);
            $manager->persist($user);
        }

        $manager->flush();
    }
}
