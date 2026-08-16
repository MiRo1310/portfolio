<?php

namespace App\Tests\phpUnit\ValueObject;

use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    function test_money_class_should_be_equal(): void
    {
        $money = new Money(100, Currency::USD);
        $money2 = new Money(100, Currency::USD);

        static::assertTrue($money->equals($money2));
    }

    function test_money_class_should_throw_exceptions_if_not_equal(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $money = new Money(100, Currency::USD);
        $money2 = new Money(10, Currency::EUR);

        $money->add($money2);
    }

    function test_money_add_correctly(): void
    {
        $money = new Money(100, Currency::USD);
        $money2 = new Money(1010, Currency::USD);

        $added = $money->add($money2);
        static::assertSame(1110, $added->getAmount());
        static::assertSame(Currency::USD, $added->getCurrency());
    }

    function test_money_subtract_correctly(): void
    {
        $money = new Money(100, Currency::USD);
        $money2 = new Money(50, Currency::USD);

        $added = $money->subtract($money2);
        static::assertSame(50, $added->getAmount());
        static::assertSame(Currency::USD, $added->getCurrency());
    }

    function test_money_subtract_correctly_with_negative_amount(): void
    {
        $money = new Money(100, Currency::USD);
        $money2 = new Money(210, Currency::USD);

        $added = $money->subtract($money2);
        static::assertSame(-110, $added->getAmount());
        static::assertSame(Currency::USD, $added->getCurrency());
    }

    function test_money_to_string_correctly(): void
    {
        $money = new Money(100, Currency::USD);

        static::assertSame("1,00 USD", $money->__toString());
    }
}
