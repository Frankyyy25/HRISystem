<?php

namespace App\Enums;

enum LeaveDetailsTypeEnums: int
{
    case EMP_LEAVE_DETAILS_TYPE_WITHIN_PHILIPPINES = 1;
    case EMP_LEAVE_DETAILS_TYPE_ABROAD = 2;
    case EMP_LEAVE_DETAILS_TYPE_IN_HOSPITAL = 3;
    case EMP_LEAVE_DETAILS_TYPE_OUT_PATIENT = 4;
    case EMP_LEAVE_DETAILS_TYPE_COMPLETION_OF_MASTERS_DEGREE = 5;
    case EMP_LEAVE_DETAILS_TYPE_BAR_BOARD_REVIEW = 6;
    case EMP_LEAVE_DETAILS_TYPE_MONETIZATION_OF_LEAVE_CREDITS = 7;
    case EMP_LEAVE_DETAILS_TYPE_TERMINAL_LEAVE = 8;

    public function label(): string
    {
        return match ($this) {
            self::EMP_LEAVE_DETAILS_TYPE_WITHIN_PHILIPPINES => 'Within Philippines',
            self::EMP_LEAVE_DETAILS_TYPE_ABROAD => 'Abroad',
            self::EMP_LEAVE_DETAILS_TYPE_IN_HOSPITAL => 'In Hospital',
            self::EMP_LEAVE_DETAILS_TYPE_OUT_PATIENT => 'Out-Patient',
            self::EMP_LEAVE_DETAILS_TYPE_COMPLETION_OF_MASTERS_DEGREE => 'Completion of Master’s Degree',
            self::EMP_LEAVE_DETAILS_TYPE_BAR_BOARD_REVIEW => 'Bar/Board Review',
            self::EMP_LEAVE_DETAILS_TYPE_MONETIZATION_OF_LEAVE_CREDITS => 'Monetization of Leave Credits',
            self::EMP_LEAVE_DETAILS_TYPE_TERMINAL_LEAVE => 'Terminal Leave',
        };
    }
}
