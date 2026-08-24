<?php

declare(strict_types=1);

namespace App\Shop\Order\Controller;


use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Repository\Order\OrderByTokenSpecification;
use App\Repository\Order\OrderByUserSpecification;
use App\Repository\Order\OrderRepository;
use App\Repository\Order\WithOrderItemsSpecification;
use App\Repository\Product\ProductByIdSpecification;
use App\Repository\Product\ProductRepository;
use App\Shop\Order\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Webmozart\Assert\Assert;

#[Route('/shop/cart', name: 'shop')]
class OrderController extends AbstractController
{
    public const TOKEN_NAME = 'cart_token';

    public function __construct(
        private readonly ProductRepository      $productRepository,
        private readonly OrderRepository        $orderRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly OrderService           $orderService,
    )
    {
    }

    #[Route('', name: '_cart_show', priority: 110)]
    public function getCart(Request $request): Response
    {
        $user = $this->getUser();
        $token = $request->cookies->get(self::TOKEN_NAME);

        $order = $this->getOrderByUserOrToken($user, $token);

        return $this->render('shop/cart/cartShow.html.twig', ['order' => $order]);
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

        $token = $request->cookies->get(self::TOKEN_NAME);
        if (!$token) {
            $token = bin2hex(random_bytes(16));
        }
        $user = $this->getUser();

        $order = $this->getOrderByUserOrToken($user, $token);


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

        $response = new JsonResponse(['message' => 'Product added to cart', 'items' => $this->getCountedItems($order)], JsonResponse::HTTP_OK);
        $response->headers->setCookie(Cookie::create(self::TOKEN_NAME, $token, strtotime('+30 days')));
        return $response;
    }

    #[Route('/remove_from_cart', name: '_remove_form_cart', priority: 110)]
    public function removeCartItem(Request $request): Response
    {
        $id = $request->request->get("id");

        $token = $request->cookies->get(self::TOKEN_NAME);

        $user = $this->getUser();
        $order = $this->getOrderByUserOrToken($user, $token);


        /** @var Order|null $order */
        if (!$order) {
            return $this->render('shop/cart/cartShow.html.twig', ['order' => null]);
        }
        $orderItem = $order->getItem((int)$id);

        $order->removeItem($orderItem);

        $this->entityManager->flush();

        return $this->render('shop/cart/cartShow.html.twig', ['order' => $order]);
    }

    #[Route('/count', name: '_cart_count', priority: 110)]
    public function getOrderItemsCount(Request $request): JsonResponse
    {
        $token = $request->cookies->get(self::TOKEN_NAME);
        $user = $this->getUser();
        $order = $this->getOrderByUserOrToken($user, $token);
        return new JsonResponse(['message' => 'Current count', 'items' => $this->getCountedItems($order)], JsonResponse::HTTP_OK);
    }

    /**
     * @param UserInterface|null $user
     * @param mixed $token
     * @return Order|null
     */
    public function getOrderByUserOrToken(?UserInterface $user, mixed $token): mixed
    {
        if ($user) {
            Assert::isInstanceOf($user, User::class);
            $order = $this->orderRepository->findOneBySpecification(
                new WithOrderItemsSpecification(
                    new OrderByUserSpecification($user)
                )
            );
        } else {
            $order = $this->orderRepository->findOneBySpecification(
                new WithOrderItemsSpecification(
                    new OrderByTokenSpecification($token)
                )
            );
        };
        return $order;
    }

    /**
     * @param Order|null $order
     * @return int
     */
    public function getCountedItems(Order|null $order): int
    {
        return $order->getOrderItems()->count();
    }
}
