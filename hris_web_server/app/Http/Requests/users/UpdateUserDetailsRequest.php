<?php

namespace App\Http\Requests\users;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;

class UpdateUserDetailsRequest extends BaseRequest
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
            'email' => 'required|email',
            'password' => 'nullable|string|min:6',
            'confirm_password' => 'nullable|string|min:6|same:password',
            'user_account_type' => 'required|integer|in:' . implode(',', $this->accountTypes),
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'email' => [
                'description' => 'The email address of the user.',
                'example' => 'johndoe@mail.com',
            ],
            'password' => [
                'description' => 'The new password for the user. If not provided, the password will not be changed.',
                'example' => 'P@ssw0rd123',
            ],
            'confirm_password' => [
                'description' => 'Confirmation of the new password. Must match the password field.',
                'example' => 'P@ssw0rd123',
            ],
            'user_account_type' => [
                'description' => 'The account type of the user.',
                'example' => ACCOUNT_TYPE_USER,
            ],
        ] + $this->apiBodyParams();
    }
}
