<?php

namespace App\ValueObject;

use InvalidArgumentException;

readonly class  Money
{
     public function __construct(private int $amount, private string $currency){

     }

     public function getAmount(): int
     {
         return $this->amount;
     }

     public function getCurrency(): string
     {
         return $this->currency;
     }

     public function add(Money $others):Money{
        if ($this->currency !== $others->currency){
            throw new InvalidArgumentException('Currency not equal');

        }

        return new Money($this->amount + $others->amount, $this->currency);
     }

     public function subtract(Money $others):Money{
         return ($this->add(self::negateAmount($others)));
     }

     public function equals(Money $others):bool{
        return $this->amount === $others->amount && $this->currency === $others->currency;
     }

     public function __toString():string{
         $formatedAmount = number_format($this->amount / 100, 2,',', '.');
         return $formatedAmount . ' ' . $this->currency ;
     }

     private static function negateAmount(Money $others):Money{
        return new Money(-$others->amount, $others->currency ) ;
     }
}
