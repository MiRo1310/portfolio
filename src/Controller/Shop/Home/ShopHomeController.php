<?php

namespace App\Controller\Shop\Home;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Services\Breadcrumb\BreadcrumbService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop', name: 'shop', priority: 100)]
class ShopHomeController extends AbstractController
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
    ){
    }

    #[Route('', name: '_home')]
    public function getShopHome(Request $request):Response
    {
        return $this->render('shop/home/home.html.twig', ['breadcrumbs' => [], 'categories' => $this->getCategories()] );
    }

    /**
     * @return Category[] array
     */
    private function getCategories():array
    {
        return $this->categoryRepository->findAll();
    }

}
