<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Users extends Model
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'employee_id',
        'email',
        'password',
        'account_type',
        'account_status',
        'is_deleted',
    ];

    protected $hidden = [
        'password',
    ];

    public function createUser(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|integer|exists:employees_personal_info,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $employee_id = $params['employee_id'];
        $email = $params['email'];
        $password = $params['password'];
        $account_type = $params['account_type'] ?? ACCOUNT_TYPE_USER;

        $insert_data = [
            'employee_id' => $employee_id,
            'email' => $email,
            'password' => $password,
            'account_type' => $account_type,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'user_id' => $insert->id,
        ];
    }

    public function getDetails(array $params = [])
    {
        $user_id = $params['user_id'] ?? null;
        $email = $params['email'] ?? null;

        $query = $this
            ->where('is_deleted', NOT_DELETED)
            ->where('account_status', ACCOUNT_STATUS_ACTIVE);

        if (!is_null($user_id)) {
            $query->where('id', $user_id);
        }

        if (!is_null($email)) {
            $query->where('email', $email);
        }

        $result = $query->first();

        if ($result) {
            return [
                'success' => true,
                'data' => $result,
            ];
        }

        return [
            'success' => false,
        ];
    }

    public function getAccountType($user_id)
    {
        $validator = validate(['user_id' => $user_id], [
            'user_id' => 'required',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $query = $this->select('account_type')
            ->where('id', $user_id)
            ->where('is_deleted', NOT_DELETED);

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'User not found.',
            ];
        }

        return [
            'success' => true,
            'account_type' => $result->account_type,
        ];
    }

    public function getUserIdByEmployeeId($employee_id)
    {
        $validator = validate(['employee_id' => $employee_id], [
            'employee_id' => 'required',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $query = $this->select('id')
            ->where('employee_id', $employee_id)
            ->where('is_deleted', NOT_DELETED);

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'User not found.',
            ];
        }

        return [
            'success' => true,
            'user_id' => $result->id,
        ];
    }

    public function updateUserDetails(int $user_id, array $params = [])
    {
        $validator = validate([
            'user_id' => $user_id,
            'params' => $params,
        ], [
            'user_id' => 'required',
            'params' => 'required|array',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $user = $this->find($user_id);
        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found.',
            ];
        }

        $update = $user->update($params);

        if (!$update) {
            return [
                'success' => false,
                'message' => 'Failed to update user details.',
            ];
        }

        return [
            'success' => true,
            'message' => 'User details updated successfully.',
        ];
    }

    public function confirmPassword(int $user_id, $password)
    {
        $user = $this->findOrFail($user_id);

        return Hash::check($password, $user->password);
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
