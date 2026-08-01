<?php

namespace App\Controller\Shop\Product;

use App\Entity\Category;
use App\Enum\ProductSort;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Services\Breadcrumb\BreadcrumbService;
use App\ValueObject\PaginatedResult;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop', name: 'shop', priority: 100)]
class ShopProductController extends AbstractController
{
    private int $initialItemsPerPage = 10;

    public function __construct(
        private readonly ProductRepository  $productRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly BreadcrumbService  $breadcrumbService
    )
    {
    }

    #[Route('/{path}', name: '_listing', requirements: ['path' => '.+'])]
    public function getProductList(Request $request, string $path): Response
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
            return $this->redirectToRoute('shop_listing', [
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
            'route' => 'shop_listing',
            'routeParams' => ['path' => $category->getSlug(), 'id' => 'shopListing'],
            'sortOptions' => ProductSort::cases(),
        ];

        if ($request->isXmlHttpRequest()) {
            return $this->render('shop/product/_listingContent.html.twig', $renderData);
        }

        return $this->render('shop/product/listing.html.twig', [
            ...$renderData,
            'categories' => $this->getCategories(),
            'breadcrumbs' => $breadcrumbs]);
    }

    /**
     * @return Category[] array
     */
    private function getCategories(): array
    {
        return $this->categoryRepository->findAll();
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
