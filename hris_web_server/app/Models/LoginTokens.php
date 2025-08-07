<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LoginTokens extends Model
{
    use HasFactory;

    protected $table = 'login_tokens';

    protected $fillable = [
        'user_id',
        'token',
    ];

    public function createToken($user_id)
    {
        $validator = Validator::make(['user_id' => $user_id], [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('login_tokens', 'user_id'),
            ],
        ]);

        if ($validator->fails()) {
            return [
                'success' => false,
                'message' => $validator->errors()->first(),
            ];
        }

        $token = genUniqueID(20);

        $this->create([
            'user_id' => $user_id,
            'token' => $token,
        ]);

        return [
            'success' => true,
            'token' => $token,
        ];
    }

    public function validateToken($token)
    {
        $result = $this->where('token', $token)->first();

        if ($result) {
            return [
                'success' => true,
                'user_id' => $result->user_id,
            ];
        }

        return [
            'success' => false,
            'message' => 'Invalid login token.',
        ];
    }

    public function getToken($user_id)
    {
        $result = $this->where('user_id', $user_id)->first();

        if ($result) {
            return [
                'success' => true,
                'token' => $result->token,
            ];
        }

        return [
            'success' => false,
            'message' => 'Token not found.',
        ];
    }
}
