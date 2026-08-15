<?php

namespace App\Exception;

use App\Entity\Product;

class InvalidQuantityException extends \DomainException
{
    public function __construct(private readonly Product $product, private readonly int $quantity)
    {
        parent::__construct(sprintf("Invalid quantity for product %s: %d", $product->getName(), $quantity));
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
