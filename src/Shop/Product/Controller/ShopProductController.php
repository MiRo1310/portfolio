<?php

namespace App\Shop\Product\Controller;

use App\Entity\Product;
use App\Repository\Category\CategoryRepository;
use App\Repository\Product\ProductBySlugSpecification;
use App\Repository\Product\ProductRepository;
use App\Shop\Category\Service\BreadcrumbService;
use App\Shop\Product\Enum\ProductSort;
use App\Shop\ValueObject\PaginatedResult;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Webmozart\Assert\Assert;

#[Route('/shop', name: 'shop', priority: 100)]
class ShopProductController extends AbstractController
{

    public function __construct(
        private readonly ProductRepository  $productRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly BreadcrumbService  $breadcrumbService
    )
    {
    }

    #[Route('/{path}', name: '_distributor', requirements: ['path' => '.+'])]
    public function pathDistributor(Request $request, string $path): Response
    {
        $product = $this->productRepository->findOneBySpecification(new ProductBySlugSpecification($path));

        if ($product) {
            Assert::isInstanceOf($product, Product::class);
            return $this->productShow($product);
        }

        return $this->getProductList($request, $path);

    }

    private function getProductList(Request $request, string $path): Response
    {

        $page = $request->query->getInt('page', 1);
        $correctedPage = $page;
        $perPage = $request->query->getInt('perPage', 10);
        $orderBy = $request->query->getString('orderBy', "");

        $totalCount = $this->productRepository->countActiveByCategorySlug($path);
        $normalizedPerPage = $this->normalizePerPage($perPage);

        if (($page - 1) * $perPage > $totalCount) {
            $correctedPage = 1;
        }

        if ($perPage !== $normalizedPerPage || $page !== $correctedPage) {
            return $this->redirectToRoute('shop_distributor', [
                'path' => $path,
                'page' => $correctedPage,
                'perPage' => $normalizedPerPage,
                'orderBy' => $orderBy,
            ]);
        }
        $sort = ProductSort::tryFrom($orderBy);

        $result = $this->productRepository->findActiveByCategorySlugWithPagination($path, $page, $perPage, $totalCount, $sort);

        $category = $this->categoryRepository->findOneBy(['slug' => $path]);
        if ($category === null) {
            throw new NotFoundHttpException();
        }

        $breadcrumbs = $this->breadcrumbService->build($category);

        $renderData = [
            'result' => $result,
            'route' => 'shop_distributor',
            'routeParams' => ['path' => $category->getSlug(), 'id' => 'shopListing'],
            'sortOptions' => ProductSort::cases(),
        ];

        if ($request->isXmlHttpRequest()) {
            return $this->render('shop/product/_listingContent.html.twig', $renderData);
        }

        return $this->render('shop/product/listing.html.twig', [
            ...$renderData,
            'breadcrumbs' => $breadcrumbs]);
    }


    private function productShow(Product $product): Response
    {

        $breadcrumbs = $this->breadcrumbService->build($product);

        return $this->render('shop/product/productShow.html.twig', ['product' => $product, 'breadcrumbs' => $breadcrumbs]);
    }

    private function normalizePerPage(int $requested): int
    {
        $min = min(PaginatedResult::SELECTABLE_PER_PAGE);
        $max = max(PaginatedResult::SELECTABLE_PER_PAGE);
        if ($requested < $min) {
            return $min;
        }
        if ($requested > $max) {
            return $max;
        }
        foreach (PaginatedResult::SELECTABLE_PER_PAGE as $value) {
            if ($requested > $value) {
                continue;
            }
            return $value;
        }
        return $max;
    }
}
