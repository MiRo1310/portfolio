<?php

namespace App\Shop\ValueObject;

use App\Entity\Category;
use App\Entity\Product;
use App\Shop\Enum\ProductSort;

class PaginatedResult
{
    public const SELECTABLE_PER_PAGE = [5, 10, 20, 30, 40, 50];
    private int $totalPages;

    public function __construct(
        private readonly array        $items,
        private readonly int          $page,
        private readonly int          $perPage,
        private readonly int          $totalCount,
        private readonly ?ProductSort $sort,

    )
    {
        $this->totalPages = ceil($this->totalCount / $this->perPage);
    }

    /**
     * @return ProductSort|null
     */
    public function getSort(): ?ProductSort
    {
        return $this->sort;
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
