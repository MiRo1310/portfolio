<?php

namespace App\Shop\Cart;

use App\Entity\Product;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidQuantityException;

class CartItem
{
    public const MAX_QUANTITY = 50;
    public const MIN_QUANTITY = 1;

    private int $quantity;


    public function __construct(
        private Product $product,
        int             $quantity,
        private ?int    $minPurchase = self::MIN_QUANTITY,
        private ?int    $maxPurchase = self::MAX_QUANTITY)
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

        if ($this->getMinPurchase() > $this->getMaxPurchase()) {
            throw new InvalidMinMaxPurchaseException($this->product, $this->getMinPurchase(), $this->getMaxPurchase());
        }

        if ($quantity < $min) {

            $this->quantity = $min;
            return;
        }

        $this->quantity = $max;
    }

    /**
     * @return int
     */
    public function getMaxPurchase(): int
    {
        return min($this->maxPurchase ?? self::MAX_QUANTITY, self::MAX_QUANTITY);
    }

    /**
     * @param int $maxPurchase
     */
    public function setMaxPurchase(int $maxPurchase): void
    {
        $this->maxPurchase = $maxPurchase;
        $this->setQuantity($this->quantity);
    }

    /**
     * @return int
     */
    public function getMinPurchase(): int
    {
        return max(self::MIN_QUANTITY, $this->minPurchase ?? self::MIN_QUANTITY);
    }

    /**
     * @param int $minPurchase
     */
    public function setMinPurchase(int $minPurchase): void
    {
        $this->minPurchase = $minPurchase;
        $this->setQuantity($this->quantity);
    }
}
