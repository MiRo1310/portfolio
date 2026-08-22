<?php

declare(strict_types=1);

namespace App\Shop\Order\Controller;


use App\Shop\Product\Repository\ProductByIdSpecification;
use App\Shop\Product\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop/cart', name: 'shop')]
class OrderController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository $productRepository
    )
    {
    }

    #[Route('/add')]
    public function addCartItem(Request $request): JsonResponse
    {
        $id = $request->request->get("id");
        $quantity = $request->request->get("quantity");
        $product = $this->productRepository->findOneBySpecification(new ProductByIdSpecification((int)$id));

        if (!$product) {
            return new JsonResponse(['error' => 'Product not found'], JsonResponse::HTTP_NOT_FOUND);
        }
//        Todo : Find cart
//        TODO: Add product to cartitem and to cart


        return new JsonResponse(['message' => 'Product added to cart'], JsonResponse::HTTP_OK);
    }
}
