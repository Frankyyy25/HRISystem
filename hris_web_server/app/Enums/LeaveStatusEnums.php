<?php

namespace App\Enums;

enum LeaveStatusEnums: int
{
    case EMP_LEAVE_STATUS_CANCELLED = 0;
    case EMP_LEAVE_STATUS_PENDING_HR = 1;
    case EMP_LEAVE_STATUS_PENDING_DEPT_HEAD = 2;
    case EMP_LEAVE_STATUS_PENDING_CITY_ADMIN_MAYOR = 3;
    case EMP_LEAVE_STATUS_APPROVED = 4;
    case EMP_LEAVE_STATUS_DECLINED = 5;

    public function label(): string
    {
        return match ($this) {
            self::EMP_LEAVE_STATUS_CANCELLED => 'Cancelled',
            self::EMP_LEAVE_STATUS_PENDING_HR => 'Pending (HR)',
            self::EMP_LEAVE_STATUS_PENDING_DEPT_HEAD => 'Pending (Department Head)',
            self::EMP_LEAVE_STATUS_PENDING_CITY_ADMIN_MAYOR => 'Pending (City Admin/Mayor)',
            self::EMP_LEAVE_STATUS_APPROVED => 'Approved',
            self::EMP_LEAVE_STATUS_DECLINED => 'Declined',
        };
    }
}
