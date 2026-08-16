<?php

namespace App\Exception;

use App\Entity\Product;

class InvalidMaxPurchaseException extends \DomainException
{
    public function __construct(
        private readonly Product $product,
        private readonly int     $maxPurchase,
    )
    {
        parent::__construct(sprintf("Invalid max-purchase for product %s: calculated min => %d", $product->getName(), $maxPurchase));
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
    public function getMaxPurchase(): int
    {
        return $this->maxPurchase;
    }
}
