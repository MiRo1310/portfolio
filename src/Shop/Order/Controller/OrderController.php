<?php

declare(strict_types=1);

namespace App\Shop\Order\Controller;


use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Repository\Order\OrderByTokenSpecification;
use App\Repository\Order\OrderByUserSpecification;
use App\Repository\Order\OrderRepository;
use App\Repository\Product\ProductByIdSpecification;
use App\Repository\Product\ProductRepository;
use App\Shop\Order\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Webmozart\Assert\Assert;

#[Route('/shop/cart', name: 'shop')]
class OrderController extends AbstractController
{
    private const TOKEN_NAME = 'cart_token';

    public function __construct(
        private readonly ProductRepository      $productRepository,
        private readonly OrderRepository        $orderRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly OrderService           $orderService
    )
    {
    }

    #[Route('/add_to_cart', name: '_add_cart', priority: 110)]
    public function addCartItem(Request $request): JsonResponse
    {
        $id = $request->request->get("id");
        $quantity = $request->request->get("quantity");
        $product = $this->productRepository->findOneBySpecification(new ProductByIdSpecification((int)$id));

        if (!$product) {
            return new JsonResponse(['error' => 'Product not found'], JsonResponse::HTTP_NOT_FOUND);
        }

        $user = $this->getUser();
        $token = $request->cookies->get(self::TOKEN_NAME);
        if (!$token) {
            $token = bin2hex(random_bytes(16));
        }

        if ($user) {
            Assert::isInstanceOf($user, User::class);
            $order = $this->orderRepository->findOneBySpecification(new OrderByUserSpecification($user));
        } else {
            $order = $this->orderRepository->findOneBySpecification(new OrderByTokenSpecification($token));
        }

        /** @var Order|null $order */
        if (!$order) {
            $order = new Order();
            if ($user) {
                Assert::isInstanceOf($user, User::class);
                $order->setUser($user);
            } else {
                $order->setToken($token);
            }

            $this->entityManager->persist($order);
        }
        $this->orderService->addItem($order, new OrderItem($product, (int)$quantity));

        $this->entityManager->flush();

        $response = new JsonResponse(['message' => 'Product added to cart'], JsonResponse::HTTP_OK);
        $response->headers->setCookie(Cookie::create(self::TOKEN_NAME, $token, strtotime('+30 days')));
        return $response;
    }
}
