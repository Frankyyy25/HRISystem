<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class ApplicationForLeaveRequest extends BaseRequest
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
            'file_attachment' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'commutation' => 'required|integer',
            'leave_type' => 'required|integer',
            'leave_details_type' => 'nullable|integer',
            'leave_details_specify' => 'nullable|string|max:255',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'file_attachment' => [
                'description' => 'An optional file attachment for the leave request, such as a medical certificate. only image file formats are allowed.',
                'example' => null,
            ],
            'commutation' => [
                'description' => 'The type of commutation for the leave request.',
                'example' => 1,
            ],
            'leave_type' => [
                'description' => 'The type of leave being requested.',
                'example' => 2,
            ],
            'leave_details_type' => [
                'description' => 'The specific type of leave details, if applicable.',
                'example' => 3,
            ],
            'leave_details_specify' => [
                'description' => 'Additional details about the leave, if applicable.',
                'example' => 'Medical leave for treatment',
            ],
            'from_date' => [
                'description' => 'The start date of the leave.',
                'example' => '2023-10-01',
            ],
            'to_date' => [
                'description' => 'The end date of the leave.',
                'example' => '2023-10-10',
            ],
        ] + $this->apiBodyParams();
    }
}
