<?php

namespace App\Shop\Category\Service;

use App\Entity\Category;
use App\Entity\Product;
use App\Shop\ValueObject\Breadcrumb;

class BreadcrumbService
{
    private array $breadcrumbs = [];

    public function build($source): array
    {
        $this->breadcrumbs = [$this->getStartBreadcrumb()];

        if ($source instanceof Category) {
            $this->buildCategoryBreadcrumb($source);
            return $this->breadcrumbs;
        }
        if ($source instanceof Product) {
            $this->buildProductBreadcrumb($source);
            return $this->breadcrumbs;
        }
        return [];
    }

    private function getStartBreadcrumb(): Breadcrumb
    {

        return new Breadcrumb("Startseite", 'shop_home');
    }

    /**
     * @param Product $product
     * @return void array
     */
    private function buildProductBreadcrumb(Product $product): void
    {
        $productCategory = $product->getCategories();
        $category = $productCategory->first();
        if ($category) {
            $this->buildCategoryBreadcrumb($category);
        }
        $this->breadcrumbs[] = new Breadcrumb($product->getName(), null);
    }

    private function buildCategoryBreadcrumb(Category $currentCategory): void
    {
        $categories = $currentCategory->getAncestors();

        foreach ($categories as $category) {
            $this->breadcrumbs[] = new Breadcrumb($category->getName(), $category->getSlug());
        }
    }
}
