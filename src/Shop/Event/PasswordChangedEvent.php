<?php

namespace App\Shop\Event;

use App\Entity\User;

class PasswordChangedEvent
{
    public function __construct(private readonly User $user)
    {
    }

    /**
     * @return User
     */
    public function getUser(): User
    {
        return $this->user;
    }
}
