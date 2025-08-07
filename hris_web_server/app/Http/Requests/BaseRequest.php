<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BaseRequest extends FormRequest
{
    protected $accountTypes = [
        ACCOUNT_TYPE_USER,
        ACCOUNT_TYPE_ADMIN,
        ACCOUNT_TYPE_DEPT_HEAD,
        ACCOUNT_TYPE_HEAD_ADMIN,
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public static function apiRules(): array
    {
        return [
            'login_token' => 'string',
            'account_type' => 'integer',
            'user_id' => 'integer',
            'employee_id' => 'integer',
        ];
    }

    public static function apiBodyParams(): array
    {
        return [
            'login_token' => [
                'description' => 'The login token of the user making the request.',
                'example' => 'OBGWDJ8DN05N4RRMMGG0',
            ],
            'account_type' => [
                'description' => 'Not required. please ignore this field.',
                'example' => null,
            ],
            'user_id' => [
                'description' => 'Not required. please ignore this field.',
                'example' => null,
            ],
            'employee_id' => [
                'description' => 'Not required. please ignore this field.',
                'example' => null,
            ],
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    protected function apiFailedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        throw new HttpResponseException(response()->json([
            'message' => $errors->first(),
            'status' => false,
        ], 200));
    }
}
