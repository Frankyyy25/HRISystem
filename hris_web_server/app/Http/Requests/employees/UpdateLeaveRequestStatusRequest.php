<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class UpdateLeaveRequestStatusRequest extends BaseRequest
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
            'leave_request_id' => 'required|integer',
            'approve_type' => 'required|in:0,1', // 0 = decline, 1 = approve
            'decline_reason' => 'nullable|string|max:255',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'leave_request_id' => [
                'description' => 'The ID of the leave request to update.',
                'example' => 1,
            ],
            'approve_type' => [
                'description' => 'The type of approval: 0 for decline, 1 for approve.',
                'example' => 1,
            ],
            'decline_reason' => [
                'description' => 'The reason for declining the leave request, if applicable.',
                'example' => 'Insufficient leave balance.',
            ],
        ] + $this->apiBodyParams();
    }
}
