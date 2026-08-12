<?php

namespace App\Shop\EventListener;

use App\Shop\Event\PasswordChangedEvent;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener]
readonly class PasswordChangedListener
{
    public function __construct(private LoggerInterface $logger)
    {

    }

    public function __invoke(PasswordChangedEvent $event): void
    {
        $this->logger->info('Password changed for user', ['userId' => $event->getUser()->getId()]);
    }
}
