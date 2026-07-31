<?php

namespace App\Controller\Shop\Product;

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
class ShopProductController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository  $productRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly BreadcrumbService $breadcrumbService
    ){

    }

    #[Route('', name: '_home')]
    public function getShopHome(Request $request):Response
    {
        return $this->render('shop/home/home.html.twig', ['breadcrumbs' => [], 'categories' => $this->getCategories()] );
    }

    #[Route('/{path}', name: '_listing', requirements: ['path' => '.+'])]
    public function getProductList(Request $request, string $path):Response
    {
        $page = $request->query->getInt('page', 1);
        $perPage = $request->query->getInt('perPage', 10);

        $result = $this->productRepository->findActiveByCategorySlugWithPagination($path, $page , $perPage);

        $category = $this->categoryRepository->findOneBy(['slug' => $path]);
        if($category === null) {
            throw new NotFoundHttpException();
        }

        $result->setCategory($category);
        $breadcrumbs = $this->breadcrumbService->build($category);

        return $this->render('shop/product/listing.html.twig', ['result' => $result, 'categories' => $this->getCategories(), 'breadcrumbs' => $breadcrumbs] );
    }

    /**
     * @return Category[] array
     */
    private function getCategories():array
    {
        return $this->categoryRepository->findAll();
    }

}
