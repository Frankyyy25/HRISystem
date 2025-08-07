<?php

namespace App\Enums;

enum CommutationEnums: int
{
    case EMP_COMMUTATION_TYPE_REQUESTED = 1;
    case EMP_COMMUTATION_TYPE_NOT_REQUESTED = 2;

    public function label(): string
    {
        return match ($this) {
            self::EMP_COMMUTATION_TYPE_REQUESTED => 'Requested',
            self::EMP_COMMUTATION_TYPE_NOT_REQUESTED => 'Not Requested',
        };
    }
}
