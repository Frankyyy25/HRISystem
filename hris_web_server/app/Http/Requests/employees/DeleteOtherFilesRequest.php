<?php

namespace App\Http\Requests\employees;

use App\Http\Requests\BaseRequest;

class DeleteOtherFilesRequest extends BaseRequest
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
            'target_file_id' => 'required',
        ] + $this->apiRules();
    }

    public function bodyParameters(): array
    {
        return [
            'target_file_id' => [
                'description' => 'The ID of the file to be deleted.',
                'example' => 1,
            ],
        ] + $this->apiBodyParams();
    }
}
