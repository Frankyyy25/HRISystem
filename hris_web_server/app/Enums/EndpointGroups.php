<?php

namespace App\Enums;

enum EndpointGroups: string
{
    //
    case EMP_LEAVE_REQUESTS = 'Employee Leave Requests';
    case EMPLOYEES = 'Employees';
    case LEAVE_REQUEST_DETAILS = 'Leave Request Details';
    case USERS = 'Users';
    case COMMON = 'Common';
}
