<?php

namespace App\Http\Resources\employees;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;
use App\Enums\CommutationEnums;
use App\Enums\LeaveTypeEnums;
use App\Enums\LeaveDetailsTypeEnums;
use App\Enums\LeaveStatusEnums;
use App\Enums\LeaveWithPayFlgEnums;

class GetEmployeesLeaveRequestsListResource extends BaseResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = collect($this->resource['data'] ?? [])->map(function ($item) {
            return [
                ...$item,
                'commutation_txt' => $this->getCommutationType($item['commutation']),
                'leave_type_txt' => $this->getLeaveType($item['leave_type']),
                'leave_details_type_txt' => $item['leave_details_type'] ? $this->getLeaveDetailsType($item['leave_details_type']) : null,
                'application_status_txt' => $this->getLeaveStatus($item['application_status']),
                'with_pay_flg_txt' => $this->getLeaveWithPayFlg($item['with_pay_flg']),
                'date_filed' => date_to_string($item['date_filed'], true),
            ];
        });

        return [
            'data' => $data ?? [],
            'has_next' => $this->resource['has_next'] ?? false,
        ] + $this->commonResponse();
    }

    private function getCommutationType(int $type): string|null
    {
        return CommutationEnums::tryFrom($type)?->label() ?? null;
    }

    private function getLeaveType(int $type): string|null
    {
        return LeaveTypeEnums::tryFrom($type)?->label() ?? null;
    }

    private function getLeaveDetailsType(int $type): string|null
    {
        return LeaveDetailsTypeEnums::tryFrom($type)?->label() ?? null;
    }

    private function getLeaveStatus(int $status): string|null
    {
        return LeaveStatusEnums::tryFrom($status)?->label() ?? null;
    }

    private function getLeaveWithPayFlg(int $flg): string|null
    {
        return LeaveWithPayFlgEnums::tryFrom($flg)?->label() ?? null;
    }
}
