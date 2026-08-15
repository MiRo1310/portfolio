<?php

namespace App\Exception;

use App\Entity\Product;

class InvalidMinMaxPurchaseException extends \DomainException
{
    public function __construct(private readonly Product $product, private readonly int $minPurchase, private readonly int $maxPurchase)
    {
        parent::__construct(sprintf("Invalid min/max purchase for product %s: calculated min => %d , calculated max => %d", $product->getName(), $minPurchase, $maxPurchase));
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

    /**
     * @return int
     */
    public function getMaxPurchase(): int
    {
        return $this->maxPurchase;
    }
}
