<?php

namespace App\Controller\ProductDetails;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/{slug}', name: 'product_details')]
class ProductDetailsController extends AbstractController
{

    #[Route('', name: '_show')]
    public function productShow(Request $request):Response
    {

        return $this->render('product/productShow.html.twig', ['product' => null]);
    }

}
