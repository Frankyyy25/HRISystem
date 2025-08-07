<?php

namespace App\Enums;

enum LeaveWithPayFlgEnums: int
{
    case LEAVE_WITH_PAY_FLG = 1;
    case LEAVE_WITHOUT_PAY_FLG = 0;

    public function label(): string
    {
        return match ($this) {
            self::LEAVE_WITH_PAY_FLG => 'With Pay',
            self::LEAVE_WITHOUT_PAY_FLG => 'Without Pay',
        };
    }
}
