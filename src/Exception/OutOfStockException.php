<?php

namespace App\Exception;

use App\Entity\Product;

class OutOfStockException extends \DomainException
{
    public function __construct(
        private readonly Product $product,
        private readonly int     $quantity)
    {
        parent::__construct(sprintf("Quantity is out of stock for product %s: quantity => %d, stock => %d", $product->getName(), $this->quantity, $this->product->getStock()));
    }

    /**
     * @return Product
     */
    public function getProduct(): Product
    {
        return $this->product;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
