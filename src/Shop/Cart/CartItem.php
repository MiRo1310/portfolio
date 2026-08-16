<?php

namespace App\Shop\Cart;

use App\Entity\Product;
use App\Entity\ValueObject\Money;
use App\Exception\InvalidMaxPurchaseException;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidMinPurchaseException;
use App\Exception\InvalidQuantityException;

class CartItem
{
    private int $quantity;


    public function __construct(
        private readonly Product $product,
        int                      $quantity,
    )
    {
        $this->setQuantity($quantity);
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

    /**
     * @param int $quantity
     */
    public function setQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidQuantityException($this->product, $quantity);
        }

        $min = max($quantity, $this->getMinPurchase());
        $max = min($this->getMaxPurchase(), $min);

        if ($quantity < $min) {
            throw new InvalidMinPurchaseException($this->product, $this->getMinPurchase());
        }
        if ($quantity > $max) {
            throw new InvalidMaxPurchaseException($this->product, $this->getMaxPurchase());
        }

        if ($this->getMinPurchase() > $this->getMaxPurchase()) {
            throw new InvalidMinMaxPurchaseException($this->product, $this->getMinPurchase(), $this->getMaxPurchase());
        }

        $this->quantity = $quantity;
    }

    /**
     * @return int
     */
    public function getMaxPurchase(): int
    {
        return $this->getProduct()->getMaxPurchase();
    }

    /**
     * @return int
     */
    public function getMinPurchase(): int
    {
        return $this->getProduct()->getMinPurchase();
    }

    public function getLineTotal(): Money
    {
        return $this->getProduct()->getPrice()->multiply($this->quantity);
    }

}
