<?php

namespace App\Shop\Home\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop', name: 'shop', priority: 100)]
class ShopHomeController extends AbstractController
{

    #[Route('', name: '_home')]
    public function getShopHome(Request $request): Response
    {
        return $this->render('shop/home/home.html.twig', ['breadcrumbs' => []]);
    }
}
