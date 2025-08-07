<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class CancelLeaveRequestRequest extends BaseRequest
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
            'leave_request_id' => 'required',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'leave_request_id' => [
                'description' => 'The ID of the leave request to be canceled.',
                'example' => 123,
            ],
        ] + $this->apiBodyParams();
    }
}
