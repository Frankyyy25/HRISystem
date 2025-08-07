<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Models\EmployeesLeaveRequest;

use App\Http\Requests\employees\GetLeavesSummaryRequest;
use App\Http\Resources\employees\GetLeavesSummaryResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

class GetLeavesSummaryReportController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetLeavesSummaryResource
     */
    #[Group(EndpointGroups::EMP_LEAVE_REQUESTS->value)]
    #[Endpoint('Get Leaves Summary Report', 'This endpoint is to retrieve the leaves report summary of the employee(s)', true)]
    public function __invoke(GetLeavesSummaryRequest $request)
    {
        //
        try {
            $post = $request->validated();

            $is_owner_flg = false;

            if (!in_array($post['account_type'], $this->superAccounts)) {
                $post['target_employee_id'] = $post['employee_id'];
                $is_owner_flg = true;
            } else {
                if (isset($post['target_employee_id']) && $post['employee_id'] === $post['target_employee_id']) {
                    $is_owner_flg = true;
                }
            }

            $result = (new EmployeesLeaveRequest)->getLeaveSummaryReport($post);

            $res = [
                'status' => true,
                'data' => $result['data'],
                'has_next' => $result['has_next'],
                'is_owner_flg' => $is_owner_flg,
            ];
        } catch (\Exception $e) {
            $res = [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }

        return new GetLeavesSummaryResource($res);
    }
}
