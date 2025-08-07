<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesChildren extends Model
{
    use HasFactory;

    protected $table = 'employees_children';

    protected $fillable = [
        'employee_id',
        'child_name',
        'child_birthdate',
    ];

    public function addEmployeeChild(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'child_name' => 'required|string|max:255',
            'child_birthdate' => 'required|date',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'child_name' => $params['child_name'],
            'child_birthdate' => $params['child_birthdate'],
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'child_id' => $insert->id,
        ];
    }

    public function getEmployeeChildren($employee_id)
    {
        $children = $this->where('employee_id', $employee_id)->get();

        if ($children->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No children found for this employee.',
            ];
        }

        return [
            'success' => true,
            'data' => $children->toArray(),
        ];
    }

    public function updateEmployeeChild($child_id, array $update_set = [])
    {
        if (empty($update_set)) {
            return [
                'success' => false,
                'message' => 'No data to update.',
            ];
        }

        foreach ($update_set as $key => $value) {
            if (!in_array($key, $this->fillable)) {
                unset($update_set[$key]);
            }
        }

        $child = $this->find($child_id);

        if (!$child->exists()) {
            return [
                'success' => false,
                'message' => 'Child not found.',
            ];
        }

        $child->update($update_set);

        return [
            'success' => true,
            'message' => 'Child details updated successfully.',
        ];
    }
}
