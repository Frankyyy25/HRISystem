<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class GetEmployeeDetailsRequest extends BaseRequest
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
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'target_employee_id' => [
                'description' => 'The ID of the employee to retrieve details for.',
                'example' => 1,
            ],
        ] + $this->apiBodyParams();
    }
}
