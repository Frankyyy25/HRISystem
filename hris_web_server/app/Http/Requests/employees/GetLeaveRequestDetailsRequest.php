<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class GetLeaveRequestDetailsRequest extends BaseRequest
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
            'leave_request_id' => 'numeric',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'leave_request_id' => [
                'description' => 'The ID of the leave request to retrieve details for. When the request is made by an non-admin account, and requestor is not the owner of the leave request, error will be thrown.',
                'example' => 1,
            ],
        ] + $this->apiBodyParams();
    }
}
