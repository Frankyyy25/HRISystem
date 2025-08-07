<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class GetEmployeesLeaveRequestsListRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'target_employee_id' => 'nullable|numeric|exists:employees_personal_info,id',
            'application_status' => 'nullable|numeric',
            'q' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'target_employee_id' => [
                'description' => 'The ID of the employee whose leave requests are being fetched. If not provided, all the requests lists will return.',
                'example' => 1,
            ],
            'application_status' => [
                'description' => 'Filter leave requests by application status. If not provided, all statuses will be included.',
                'example' => 1,
            ],
            'q' => [
                'description' => 'Search query to filter leave requests by employee name or other criteria.',
                'example' => 'John Doe',
            ],
            'page' => [
                'description' => 'The page number for pagination. Defaults to 1.',
                'example' => 1,
            ],
            'limit' => [
                'description' => 'The number of leave requests to return per page. Defaults to 10, maximum is 200.',
                'example' => 10,
            ],
        ] + $this->apiBodyParams();
    }
}
