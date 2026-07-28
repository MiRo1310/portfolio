<?php

namespace App\Controller\Shop\ProductDetails;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{slug}', name: 'product_details')]
class ProductDetailsController extends AbstractController
{
    public function __construct(private ProductRepository $productRepository)
    {
    }


    #[Route('', name: '_show')]
    public function productShow(Request $request):Response
    {
        $slug = str_replace( "/", '',$request->getPathInfo());

        $product = $this->productRepository->findBySlug($slug);

        if(!$product){
            return $this->redirectToRoute('home_render');
        }

        return $this->render('product/productShow.html.twig', ['product' => $product]);
    }

}
