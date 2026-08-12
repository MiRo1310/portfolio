<?php

namespace App\Shop\Service;

use App\Entity\User;
use App\Shop\Event\PasswordChangedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface      $entityManager,
        private readonly EventDispatcherInterface    $eventDispatcher
    )
    {
    }

    public function setPassword(User $user, string $password, bool $flush = true): void
    {
        $user->setHashedPassword($this->passwordHasher->hashPassword($user, $password));

        if ($flush) {
            $this->entityManager->flush();
        }
    }

    public function updatePassword(User $user, string $password): void
    {
        $this->setPassword($user, $password);
        $this->eventDispatcher->dispatch(new PasswordChangedEvent($user));
    }
}
