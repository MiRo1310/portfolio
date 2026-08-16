<?php

namespace App\Exception;

use App\Shop\Cart\Cart;

class CartMaxFilledException extends \DomainException
{
    public function __construct(
        private readonly Cart $cart,
    )
    {
        parent::__construct("Cart is full");
    }

    /**
     * @return Cart
     */
    public function getCart(): Cart
    {
        return $this->cart;
    }
}
