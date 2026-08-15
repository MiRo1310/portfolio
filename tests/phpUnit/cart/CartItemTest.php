<?php

declare(strict_types=1);

namespace App\Tests\phpUnit\cart;

use App\Entity\Product;
use App\Entity\ValueObject\Money;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidQuantityException;
use App\Shop\Cart\CartItem;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;


class CartItemTest extends KernelTestCase
{
    public function test_set_correct_qty(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 1, 5, 10);

        static::assertSame(5, $cartItem->getQuantity());
        $cartItem = new CartItem($product, 20, 5, 10);
        static::assertSame(10, $cartItem->getQuantity());

        $cartItem = new CartItem($product, 2, 5, 20);
        static::assertSame(5, $cartItem->getQuantity());

        $cartItem = new CartItem($product, 15, 10, 11);
        static::assertSame(11, $cartItem->getQuantity());

        $cartItem = new CartItem($product, 15, 10, 10);
        static::assertSame(10, $cartItem->getQuantity());

        $cartItem = new CartItem($product, 2, 10, 10);
        static::assertSame(10, $cartItem->getQuantity());
    }

    public function test_expect_exception_with_zero_quantity(): void
    {
        $this->expectException(InvalidQuantityException::class);
        $product = new Product("Test", "test", new Money(100, "EUR"));
        new CartItem($product, 0, 5, 10);
    }

    public function test_expect_exception_with_negative_quantity(): void
    {
        $this->expectException(InvalidQuantityException::class);
        $product = new Product("Test", "test", new Money(100, "EUR"));
        new CartItem($product, -10, 5, 10);
    }

    public function test_expect_exception_when_min_purchase_greater_than_max_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, "EUR"));
        new CartItem($product, 10, 12, 11);
    }

    public function test_expect_correct_quantity_when_manuel_set_min_purchase(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 5, 5, 10);
        $cartItem->setMinPurchase(7);
        static::assertSame(7, $cartItem->getQuantity());
    }

    public function test_expect_correct_quantity_when_manuel_set_max_purchase(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9, 5, 10);
        $cartItem->setMaxPurchase(7);
        static::assertSame(7, $cartItem->getQuantity());
    }

    public function test_expect_correct_default_max_purchase(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9, 5, 1000);

        static::assertSame(CartItem::MAX_QUANTITY, $cartItem->getMaxPurchase());
    }

    public function test_expect_correct_default_min_purchase(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9, -5, 1000);

        static::assertSame(CartItem::MIN_QUANTITY, $cartItem->getMinPurchase());
    }

    public function test_expect_correct_default_min_purchase_unset(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9 );

        static::assertSame(CartItem::MIN_QUANTITY, $cartItem->getMinPurchase());
    }
 public function test_expect_correct_default_max_purchase_unset(): void
    {
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9 );

        static::assertSame(CartItem::MAX_QUANTITY, $cartItem->getMaxPurchase());
    }

    public function test_expect_exception_on_set_invalid_min_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9 );
        $cartItem->setMinPurchase(500);
    }

    public function test_expect_exception_on_set_invalid_max_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, "EUR"));
        $cartItem = new CartItem($product, 9 );
        $cartItem->setMaxPurchase(-50);
    }
}
