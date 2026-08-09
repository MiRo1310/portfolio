<?php

namespace App\Shop\Category\Extension;

use App\Shop\Category\Repository\CategoryRepository;
use Twig\Attribute\AsTwigFunction;

class CategoryExtension
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository
    )
    {
    }

    #[AsTwigFunction('shop_categories')]
    public function getCategories(): array
    {
        return $this->categoryRepository->findAll();
    }
}
