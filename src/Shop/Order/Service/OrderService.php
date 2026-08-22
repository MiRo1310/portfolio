<?php

namespace App\Shop\Order\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Exception\CartMaxFilledException;
use App\Exception\InvalidMaxPurchaseException;
use App\Exception\InvalidMinPurchaseException;
use App\Exception\InvalidQuantityException;
use App\Exception\OutOfStockException;
use Exception;

class OrderService
{
    private const MAX_ITEMS_PER_CART = 30;

    /**
     * @param OrderItem[] $items
     * @throws Exception
     */
    public function addItems(Order $cart, array $items): void
    {
        foreach ($items as $item) {
            $this->addItem($cart, $item);
        }
    }

    /**
     * @param Order $cart
     * @param OrderItem $cartItem
     * @throws Exception
     */
    public function addItem(Order $cart, OrderItem $cartItem): void
    {
        if ($cart->hasItem($cartItem)) {
            $this->mergeCartItem($cart, $cartItem);
            return;
        }

        if ($this->isMaxFilled($cart)) {
            throw new CartMaxFilledException($cart);
        };

        $this->assertValidQuantity($cartItem, $cartItem->getQuantity());
        $cart->addOrderItem($cartItem);
    }

    /**
     * @throws Exception
     */
    public function mergeCartItem(Order $card, OrderItem $cartItem): void
    {
        $item = $card->getItem($cartItem->getProduct()->getId());
        if (!$item) {
            throw new Exception('Item not found in cart');
        }

        $updatedQuantity = $item->getQuantity() + $cartItem->getQuantity();

        $this->assertValidQuantity($cartItem, $updatedQuantity);
        $item->setQuantity($updatedQuantity);
    }

    /**
     * @param OrderItem $cartItem
     * @param int $quantity
     * @return void
     */
    private function assertValidQuantity(OrderItem $cartItem, int $quantity): void
    {

        if ($quantity <= 0) {
            throw new InvalidQuantityException($cartItem->getProduct(), $quantity);
        }

        if ($quantity < $cartItem->getMinPurchase()) {
            throw new InvalidMinPurchaseException($cartItem->getProduct(), $cartItem->getMinPurchase());
        }

        if ($quantity > $cartItem->getMaxPurchase()) {
            throw new InvalidMaxPurchaseException($cartItem->getProduct(), $cartItem->getMaxPurchase());
        }

        if ($quantity > $cartItem->getProduct()->getStock()) {
            throw new OutOfStockException($cartItem->getProduct(), $quantity);
        }
    }

    private function isMaxFilled(Order $cart): bool
    {
        return count($cart->getOrderItems()) >= self::MAX_ITEMS_PER_CART;
    }
}
