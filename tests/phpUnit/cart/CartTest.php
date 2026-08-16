<?php

namespace App\Tests\phpUnit\cart;

use App\Entity\Product;
use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;
use App\Exception\CartMaxFilledException;
use App\Exception\InvalidMaxPurchaseException;
use App\Exception\OutOfStockException;
use App\Shop\Cart\Cart;
use App\Shop\Cart\CartItem;
use App\Shop\Cart\Service\CartService;
use App\Tests\phpUnit\product\ProductsTrait;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CartTest extends KernelTestCase
{
    use ProductsTrait;

    public function test_cart_has_exception_with_more_than_one_currency(): void
    {
        $cartService = new CartService();
        $this->expectException(\Exception::class);
        $cart = new Cart();
        $products = $this->getRandomProducts(3);

        $product1 = $products[0];
        $product2 = $products[1];
        $product3 = $products[2];
        $product3->setPrice(new Money(500, Currency::USD));

        $cartService->addItems($cart, [new CartItem($product1, 1), new CartItem($product2, 5), new CartItem($product3, 5)]);
        $cart->getSubtotal()->getAmount();
    }

    public function test_cart_has_correct_total_sub_with_items(): void
    {
        $cartService = new CartService();
        $cart = new Cart();
        $products = $this->getRandomProducts(3);

        $product1 = $products[0];
        $product1->setStock(10);
        $product2 = $products[1];
        $product2->setStock(6);
        $product3 = $products[2];
        $product3->setStock(10);

        $cartService->addItems($cart, [new CartItem($product1, 1), new CartItem($product2, 5)]);

        $cartService->addItem($cart, new CartItem($product3, 2));

        $sum = $product1->getPrice()->getAmount() + $product2->getPrice()->getAmount() * 5 + $product3->getPrice()->getAmount() * 2;

        static::assertSame($sum, $cart->getSubtotal()->getAmount());
    }

    public function test_cart_has_correct_total_sub_with_one_item(): void
    {
        $cartService = new CartService();
        $cart = new Cart();
        $product = $this->getRandomProduct();
        $product->setStock(10);

        $cartService->addItem($cart, new CartItem($product, 10));

        $sum = $product->getPrice()->getAmount() * 10;

        static::assertSame($sum, $cart->getSubtotal()->getAmount());
    }

    public function test_cart_has_total_sub_0_with_empty_items(): void
    {
        $cart = new Cart();

        static::assertSame(0, $cart->getSubtotal()->getAmount());
    }

    public function test_can_be_cleared(): void
    {
        $cartService = new CartService();
        $cart = new Cart();
        $products = $this->getRandomProducts(3);

        $product1 = $products[0];
        $product1->setStock(10);
        $product2 = $products[1];
        $product2->setStock(10);
        $product3 = $products[2];
        $product3->setStock(10);

        $cartService->addItems($cart, [new CartItem($product1, 1), new CartItem($product2, 5)]);

        $cartService->addItem($cart, new CartItem($product3, 2));

        static::assertSame(3, count($cart->getItems()));
        static::assertFalse($cart->isEmpty());

        $cart->clear();
        static::assertTrue($cart->isEmpty());
        static::assertSame(0, count($cart->getItems()));
    }

    public function test_item_can_be_removed(): void
    {
        $cartService = new CartService();
        $cart = new Cart();
        $products = $this->getRandomProducts(3);

        $product1 = $products[0];
        $product1->setStock(10);
        $product2 = $products[1];
        $product2->setStock(10);
        $product3 = $products[2];
        $product3->setStock(10);

        $cartItem1 = new CartItem($product1, 1);
        $cartItem2 = new CartItem($product2, 5);
        $cartItem3 = new CartItem($product3, 2);
        $cartService->addItems($cart, [$cartItem1, $cartItem2]);

        $cartService->addItem($cart, $cartItem3);

        static::assertSame(3, count($cart->getItems()));

        $cart->removeItem($cartItem2);
        static::assertSame(2, count($cart->getItems()));
        static::assertFalse($cart->isEmpty());

        static::assertTrue($cart->hasItem($cartItem1));
        static::assertFalse($cart->hasItem($cartItem2));
        static::assertTrue($cart->hasItem($cartItem3));
    }

    public function test_add_item_to_cart(): void
    {
        $cartService = new CartService();
        $cart = new Cart();
        $products = $this->getRandomProducts(2);

        $cartItem = new CartItem($products[0], 1);
        $cartItem2 = new CartItem($products[1], 1);

        $cartService->addItem($cart, $cartItem);
        $cartService->addItem($cart, $cartItem);
        $cartService->addItem($cart, $cartItem2);

        static::assertSame(2, count($cart->getItems()));
        static::assertSame(2, $cart->getItem($cartItem->getProduct()->getId())->getQuantity());
    }

    public function test_get_out_of_stock_exception_on_add_item(): void
    {
        $this->expectException(OutOfStockException::class);
        $cartService = new CartService();
        $cart = new Cart();
        $product = $this->getRandomProduct();
        $product->setStock(2);

        $cartItem = new CartItem($product, 5);

        $cartService->addItem($cart, $cartItem);
    }

    public function test_get_out_of_stock_exception_on_merge(): void
    {
        $this->expectException(OutOfStockException::class);
        $cartService = new CartService();
        $cart = new Cart();
        $product = $this->getRandomProduct();
        $product->setStock(5);

        $cartItem = new CartItem($product, 2);
        $cartItem2 = new CartItem($product, 6);

        $cartService->addItem($cart, $cartItem);
        $cartService->addItem($cart, $cartItem2);
    }

    public function test_greater_max_purchase_exception_on_merge(): void
    {
        $this->expectException(InvalidMaxPurchaseException::class);
        $cartService = new CartService();
        $cart = new Cart();
        $product = $this->getRandomProduct();
        $product->setStock(100);

        $cartItem = new CartItem($product, 2);
        $cartItem2 = new CartItem($product, 5);
        $product->setMaxPurchase(4);

        $cartService->addItem($cart, $cartItem);
        $cartService->addItem($cart, $cartItem2);
    }

    public function test_filled_cart_exception_on_merge(): void
    {
        $this->expectException(CartMaxFilledException::class);
        $cartService = new CartService();
        $cart = new Cart();
        $products = $this->getRandomProducts(32);

        $cartService->addItems($cart, array_map(fn(Product $product): CartItem => new CartItem($product, 2), $products));
    }

    public function test_add_quantity_greater_max_purchase_exception(): void
    {
        $this->expectException(InvalidMaxPurchaseException::class);
        $cartService = new CartService();
        $cart = new Cart();
        $product = $this->getRandomProduct();

        $cartService->addItem($cart, new CartItem($product, 100));
    }
}
