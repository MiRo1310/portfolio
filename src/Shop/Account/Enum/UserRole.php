<?php

namespace App\Shop\Account\Enum;

enum UserRole: string
{
    case Admin = 'ROLE_ADMIN';
    case Customer = 'ROLE_USER';
}
