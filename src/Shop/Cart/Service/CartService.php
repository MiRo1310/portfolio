<?php

namespace App\Shop\Cart\Service;

use App\Exception\CartMaxFilledException;
use App\Exception\InvalidMaxPurchaseException;
use App\Exception\InvalidMinPurchaseException;
use App\Exception\InvalidQuantityException;
use App\Exception\OutOfStockException;
use App\Shop\Cart\Cart;
use App\Shop\Cart\CartItem;
use Exception;

class CartService
{
    private const MAX_ITEMS_PER_CART = 30;

    /**
     * @param CartItem[] $items
     * @throws Exception
     */
    public function addItems(Cart $cart, array $items): void
    {
        foreach ($items as $item) {
            $this->addItem($cart, $item);
        }
    }

    /**
     * @param Cart $cart
     * @param CartItem $cartItem
     * @throws Exception
     */
    public function addItem(Cart $cart, CartItem $cartItem): void
    {
        if ($cart->hasItem($cartItem)) {
            $this->mergeCartItem($cart, $cartItem);
            return;
        }

        if ($this->isMaxFilled($cart)) {
            throw new CartMaxFilledException($cart);
        };

        $this->assertValidQuantity($cartItem, $cartItem->getQuantity());
        $cart->addItem($cartItem);
    }

    /**
     * @throws Exception
     */
    public function mergeCartItem(Cart $card, CartItem $cartItem): void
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
     * @param CartItem $cartItem
     * @param int $quantity
     * @return void
     */
    private function assertValidQuantity(CartItem $cartItem, int $quantity): void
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

    private function isMaxFilled(Cart $cart): bool
    {
        return count($cart->getItems()) >= self::MAX_ITEMS_PER_CART;
    }
}
