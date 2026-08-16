<?php

namespace App\Entity\ValueObject;

use Doctrine\ORM\Mapping as ORM;
use InvalidArgumentException;

#[ORM\Embeddable]
readonly class  Money
{
    public function __construct(
        #[ORM\Column(type: 'integer')]
        private int      $amount,
        #[ORM\Column(length: 3, enumType: Currency::class)]
        private Currency $currency)
    {
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function add(Money $others): Money
    {
        if ($this->currency !== $others->currency) {
            throw new InvalidArgumentException('Currency not equal');

        }

        return new Money($this->amount + $others->amount, $this->currency);
    }

    public function subtract(Money $others): Money
    {
        return ($this->add(self::negateAmount($others)));
    }

    public function equals(Money $others): bool
    {
        return $this->amount === $others->amount && $this->currency === $others->currency;
    }

    public function __toString(): string
    {
        $formatedAmount = number_format($this->amount / 100, 2, ',', '.');
        return $formatedAmount . ' ' . $this->currency->value;
    }

    private static function negateAmount(Money $others): Money
    {
        return new Money(-$others->amount, $others->currency);
    }

    public function multiply(int $quantity): Money
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException(sprintf("Invalid quantity. Quantity should be greater than zero, received: %d", $quantity));
        }

        return new Money($this->amount * $quantity, $this->currency);
    }
}
