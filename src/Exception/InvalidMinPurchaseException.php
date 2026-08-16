<?php

namespace App\Exception;

use App\Entity\Product;

class InvalidMinPurchaseException extends \DomainException
{
    public function __construct(
        private readonly Product $product,
        private readonly int     $minPurchase,
    )
    {
        parent::__construct(sprintf("Invalid min-purchase for product %s: calculated min => %d", $product->getName(), $minPurchase));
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
    public function getMinPurchase(): int
    {
        return $this->minPurchase;
    }
}
