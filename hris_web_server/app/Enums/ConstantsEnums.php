<?php

namespace App\Enums;

enum ConstantsEnums: string
{
    case LEAVE_WITH_PAY_FLG = '1';
    case LEAVE_WITHOUT_PAY_FLG = '0';

    public function asInt(): int
    {
        return (int) $this->value;
    }
}
