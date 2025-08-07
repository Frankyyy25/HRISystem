<?php

namespace App\Http\Resources\employees;

use Illuminate\Http\Request;
use App\Http\Resources\BaseResource;
use App\Enums\CommutationEnums;
use App\Enums\LeaveTypeEnums;
use App\Enums\LeaveDetailsTypeEnums;
use App\Enums\LeaveStatusEnums;
use App\Enums\LeaveWithPayFlgEnums;

class GetLeaveRequestDetailsResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $rawData = $this->resource['data'] ?? [];

        $isList = array_is_list($rawData);

        if ($isList) {
            $data = collect($rawData)->map(function ($item) {
                return $this->transformLeaveRequestItem($item);
            });
        } else {
            $data = $this->transformLeaveRequestItem($rawData);
        }

        return [
            'data' => $data ?? [],
            'is_owner_flg' => $this->resource['is_owner_flg'] ?? false,
        ] + $this->commonResponse();
    }

    private function transformLeaveRequestItem($item): array
    {
        return [
            ...$item,
            'commutation_txt' => $this->getCommutationType($item['commutation']),
            'leave_type_txt' => $this->getLeaveType($item['leave_type']),
            'leave_details_type_txt' => $item['leave_details_type'] ? $this->getLeaveDetailsType($item['leave_details_type']) : null,
            'application_status_txt' => $this->getLeaveStatus($item['application_status']),
            'with_pay_flg_txt' => $this->getLeaveWithPayFlg($item['with_pay_flg']),
            'date_filed' => date_to_string($item['date_filed'], true),
            'from_date_txt' => date_to_string($item['from_date']),
            'to_date_txt' => date_to_string($item['to_date']),
        ];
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
