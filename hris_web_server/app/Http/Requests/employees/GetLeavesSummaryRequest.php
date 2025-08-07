<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class GetLeavesSummaryRequest extends BaseRequest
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
            'target_employee_id' => 'nullable|numeric',
            'q' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'target_employee_id' => [
                'description' => 'The ID of the employee for whom to retrieve the leave summary. If not provided and the requestor is an admin, all employees\' summaries will be returned. If provided, the requestor must be an admin or the employee themselves.',
                'example' => 1,
            ],
            'q' => [
                'description' => 'Search query to filter by employee name.',
                'example' => 'John Doe',
            ],
            'page' => [
                'description' => 'The page number for pagination. Defaults to 1.',
                'example' => 1,
            ],
            'limit' => [
                'description' => 'The number of leave summary to return per page. Defaults to 10, maximum is 200.',
                'example' => 10,
            ],
        ] + $this->apiBodyParams();
    }
}
