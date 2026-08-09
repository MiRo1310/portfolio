<?php

namespace App\Shop\Product\Enum;

enum ProductSort: string
{
    case PriceAsc = 'price_asc';
    case PriceDesc = 'price_desc';
    case NameAsc = 'name_asc';
    case NameDesc = 'name_desc';

    public function field(): string
    {
        return match ($this) {
            self::PriceAsc, self::PriceDesc => 'p.price.amount',
            self::NameAsc, self::NameDesc => 'p.name',
        };
    }

    public function direction(): string
    {
        return match ($this) {
            self::PriceDesc, self::NameDesc => 'DESC',
            self::PriceAsc, self::NameAsc => 'ASC',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::PriceDesc => "Preis absteigend",
            self::PriceAsc => "Preis aufsteigend",
            self::NameAsc => "Name aufsteigend",
            self::NameDesc => "Name absteigend",
        };
    }
}
