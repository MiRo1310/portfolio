<?php

namespace App\Shop\Product\Controller;

use App\Shop\Category\Service\BreadcrumbService;
use App\Shop\Product\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{slug}', name: 'product_details')]
class ProductDetailsController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly BreadcrumbService $breadcrumbService)
    {
    }


    #[Route('', name: '_show')]
    public function productShow(string $slug): Response
    {
        $product = $this->productRepository->findBySlug($slug);

        if (!$product) {
            return $this->redirectToRoute('home_render');
        }
        $breadcrumbs = $this->breadcrumbService->build($product);

        return $this->render('shop/product/productShow.html.twig', ['product' => $product, 'breadcrumbs' => $breadcrumbs]);
    }

}
