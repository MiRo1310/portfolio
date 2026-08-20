<?php

declare(strict_types=1);

namespace App\Shop\Cart\Controller;


use App\Shop\Product\Repository\ProductByIdSpecification;
use App\Shop\Product\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop/cart', name: 'shop')]
class CartController extends AbstractController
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
        $product = $this->productRepository->findBySpecification(new ProductByIdSpecification((int)$id));

        return new JsonResponse();
    }
}
