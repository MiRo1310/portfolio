<?php

namespace App\Shop\Account\Enum;

enum Gender: string
{
    case None = 'none';
    case Male = 'male';
    case Female = 'female';
    case Other = 'other';
}
