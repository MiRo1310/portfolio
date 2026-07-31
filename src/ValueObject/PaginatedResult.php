<?php

namespace App\ValueObject;

use App\Entity\Category;
use App\Entity\Product;

class PaginatedResult
{
    public const SELECTABLE_PER_PAGE = [5,10, 20, 30, 40, 50];
    private int $totalPages;
    private ?Category $category;

    public function __construct(
        private readonly array $items,
        private readonly int   $page,
        private readonly int   $perPage,
        private readonly int   $totalCount,

    ){
        $this->totalPages = ceil($this->totalCount / $this->perPage);
    }


    /**
     * @return Category|null
     */
    public function getCategory(): ?Category
    {
        return $this->category;
    }

    /**
     * @param Category|null $category
     */
    public function setCategory(?Category $category): void
    {
        $this->category = $category;
    }

    /**
     * @return int
     */
    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    /**
     * @return array
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @return int
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * @return int
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * @return int
     */
    public function getTotalCount(): int
    {
        return $this->totalCount;
    }
}
