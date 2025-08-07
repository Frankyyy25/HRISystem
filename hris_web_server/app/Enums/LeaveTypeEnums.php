<?php

namespace App\Enums;

enum LeaveTypeEnums: int
{
    case EMP_LEAVE_TYPE_VACATION_LEAVE = 1;
    case EMP_LEAVE_TYPE_MANDATORY_FORCED_LEAVE = 2;
    case EMP_LEAVE_TYPE_SICK_LEAVE = 3;
    case EMP_LEAVE_TYPE_MATERNITY_LEAVE = 4;
    case EMP_LEAVE_TYPE_PATERNITY_LEAVE = 5;
    case EMP_LEAVE_TYPE_SPECIAL_PRIVILEGE_LEAVE = 6;
    case EMP_LEAVE_TYPE_SOLO_PARENT_LEAVE = 7;
    case EMP_LEAVE_TYPE_STUDY_LEAVE = 8;
    case EMP_LEAVE_TYPE_10_DAY_VAWC_LEAVE = 9;
    case EMP_LEAVE_TYPE_REHABILITATION_PRIVILEGE = 10;
    case EMP_LEAVE_TYPE_SPECIAL_LEAVE_BENEFITS_FOR_WOMEN = 11;
    case EMP_LEAVE_TYPE_SPECIAL_EMERGENCY_CALAMITY_LEAVE = 12;
    case EMP_LEAVE_TYPE_ADOPTION_LEAVE = 13;
    case EMP_LEAVE_TYPE_OTHERS = 14;

    public function label(): string
    {
        return match ($this) {
            self::EMP_LEAVE_TYPE_VACATION_LEAVE => 'Vacation Leave',
            self::EMP_LEAVE_TYPE_MANDATORY_FORCED_LEAVE => 'Mandatory/Forced Leave',
            self::EMP_LEAVE_TYPE_SICK_LEAVE => 'Sick Leave',
            self::EMP_LEAVE_TYPE_MATERNITY_LEAVE => 'Maternity Leave',
            self::EMP_LEAVE_TYPE_PATERNITY_LEAVE => 'Paternity Leave',
            self::EMP_LEAVE_TYPE_SPECIAL_PRIVILEGE_LEAVE => 'Special Privilege Leave',
            self::EMP_LEAVE_TYPE_SOLO_PARENT_LEAVE => 'Solo Parent Leave',
            self::EMP_LEAVE_TYPE_STUDY_LEAVE => 'Study Leave',
            self::EMP_LEAVE_TYPE_10_DAY_VAWC_LEAVE => '10-Day VAWC Leave',
            self::EMP_LEAVE_TYPE_REHABILITATION_PRIVILEGE => 'Rehabilitation Privilege',
            self::EMP_LEAVE_TYPE_SPECIAL_LEAVE_BENEFITS_FOR_WOMEN => 'Special Leave Benefits for Women',
            self::EMP_LEAVE_TYPE_SPECIAL_EMERGENCY_CALAMITY_LEAVE => 'Special Emergency Calamity Leave',
            self::EMP_LEAVE_TYPE_ADOPTION_LEAVE => 'Adoption Leave',
            self::EMP_LEAVE_TYPE_OTHERS => 'Others',
        };
    }
}
