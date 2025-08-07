<?php

namespace App\Http\Requests\common;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;

class GetNotificationsRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator)
    {
        $this->apiFailedValidation($validator);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|integer',
            'read_flg' => 'nullable|integer',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'type' => [
                'description' => 'The type of notifications to retrieve. if not provided, all types will be returned. 1 - for all notifications, 2 - for leave request.',
                'example' => 1,
            ],
            'read_flg' => [
                'description' => 'Filter notifications by read status. 0 for unread, 1 for read. Default value is 0.',
                'example' => 0,
            ],
        ] + $this->apiBodyParams();
    }
}
