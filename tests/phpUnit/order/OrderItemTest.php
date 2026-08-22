<?php

declare(strict_types=1);

namespace App\Tests\phpUnit\order;

use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidQuantityException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;


class OrderItemTest extends KernelTestCase
{

    public function test_expect_exception_with_zero_quantity(): void
    {
        $this->expectException(InvalidQuantityException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, 0);
    }

    public function test_expect_exception_with_negative_quantity(): void
    {
        $this->expectException(InvalidQuantityException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, -10);
    }

    public function test_expect_exception_when_min_purchase_greater_than_max_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, 10);
        $product->setMinPurchase(12);
        $product->setMaxPurchase(11);
    }

    public function test_expect_correct_default_max_purchase(): void
    {
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        $cartItem = new OrderItem($product, 9);
        $product->setMinPurchase(5);
        $product->setMaxPurchase(1000);

        static::assertSame(Product::MAX_PURCHASE, $cartItem->getMaxPurchase());
    }

    public function test_expect_correct_default_min_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, 9);
        $product->setMinPurchase(-1);
    }

    public function test_expect_correct_default_min_purchase_unset(): void
    {
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        $cartItem = new OrderItem($product, 9);

        static::assertSame(Product::MIN_PURCHASE, $cartItem->getMinPurchase());
    }

    public function test_expect_correct_default_max_purchase_unset(): void
    {
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        $cartItem = new OrderItem($product, 9);

        static::assertSame(Product::MAX_PURCHASE, $cartItem->getMaxPurchase());
    }

    public function test_expect_exception_on_set_invalid_min_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, 9);
        $product->setMinPurchase(500);
    }

    public function test_expect_exception_on_set_invalid_max_purchase(): void
    {
        $this->expectException(InvalidMinMaxPurchaseException::class);
        $product = new Product("Test", "test", new Money(100, Currency::EUR));
        new OrderItem($product, 9);
        $product->setMaxPurchase(-50);
    }

    public function test_expect_correct_line_total(): void
    {
        $product = new Product("Test", "test", new Money(100, Currency::USD));
        $cartItem = new OrderItem($product, 9);
        static::assertSame(900, $cartItem->getLineTotal()->getAmount());
        static::assertSame(Currency::USD, $cartItem->getLineTotal()->getCurrency());
    }
}
