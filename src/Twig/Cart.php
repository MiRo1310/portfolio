<?php

namespace App\Twig;

use App\Entity\User;
use App\Repository\Order\OrderByTokenSpecification;
use App\Repository\Order\OrderByUserSpecification;
use App\Repository\Order\OrderRepository;
use App\Repository\Order\WithOrderItemsSpecification;
use App\Shop\Order\Controller\OrderController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Attribute\AsTwigFunction;
use Webmozart\Assert\Assert;

class Cart
{

    public function __construct(
        private OrderRepository $orderRepository,
        private Security        $security,
        private RequestStack    $requestStack,)
    {

    }

    #[AsTwigFunction('cart_count')]
    public function getCartCount(): int
    {
        $user = $this->security->getUser();
        $token = $this->requestStack->getCurrentRequest()->cookies->get(OrderController::TOKEN_NAME);

        if ($user) {
            Assert::isInstanceOf($user, User::class);
            return $this->orderRepository->getCountBySpecification(
                new WithOrderItemsSpecification(
                    new OrderByUserSpecification($user)
                )
            );
        } else {
            return $this->orderRepository->getCountBySpecification(
                new WithOrderItemsSpecification(
                    new OrderByTokenSpecification($token)
                )
            );
        }
    }
}
