<?php

namespace App\Exception;


use App\Entity\Order;

class CartMaxFilledException extends \DomainException
{
    public function __construct(
        private readonly Order $cart,
    )
    {
        parent::__construct("Cart is full");
    }

    /**
     * @return Order
     */
    public function getCart(): Order
    {
        return $this->cart;
    }
}
