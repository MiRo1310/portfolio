<?php

namespace App\Shop\Cart;

use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;
use Exception;

class Cart
{
    private array $items = [];

    /**
     * @param CartItem $cartItem
     * @throws Exception
     */
    public function addItem(CartItem $cartItem): void
    {
        $this->items[] = $cartItem;
    }

    /**
     * @return CartItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getItem(int $productId): ?CartItem
    {
        foreach ($this->items as $item) {
            if ($item->getProduct()->getId() === $productId) {
                return $item;
            }
        }
        return null;
    }

    /**
     * @throws Exception
     */
    public function getSubtotal(): Money
    {
        $subTotal = 0;
        /** @var CartItem $item */
        foreach ($this->items as $item) {

            if ($item->getProduct()->getPrice()->getCurrency()->value != Currency::EUR->value) {
                throw new Exception('Cart items must be in EUR currency');
            }
            $price = $item->getProduct()->getPrice();
            $subTotal += $price->multiply($item->getQuantity())->getAmount();
        }
        return new Money($subTotal, Currency::EUR);
    }

    public function isEmpty(): bool
    {
        return count($this->items) === 0;
    }

    public function removeItem(CartItem $cartItem): void
    {
        $this->items = array_filter($this->items, function (CartItem $item) use ($cartItem) {
            return $item->getProduct()->getId() !== $cartItem->getProduct()->getId();
        });
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function hasItem(CartItem $cartItem): bool
    {
        return array_any($this->items, fn($item) => $item->getProduct()->getId() === $cartItem->getProduct()->getId());
    }
}
