<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesWorkExp extends Model
{
    use HasFactory;

    protected $table = 'employees_work_exp';

    protected $fillable = [
        'employee_id',
        'inclusive_date_from',
        'inclusive_date_to',
        'position_title',
        'department',
        'monthly_salary',
        'salary',
        'status_of_appointment',
        'govt_service',
    ];

    public function addEmployeeWorkExp(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'inclusive_date_from' => 'required|date',
            'inclusive_date_to' => 'required|date|after_or_equal:inclusive_date_from',
            'position_title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'monthly_salary' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'status_of_appointment' => 'required|string|max:255',
            'govt_service' => 'required|integer|in:1,0',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'inclusive_date_from' => $params['inclusive_date_from'],
            'inclusive_date_to' => $params['inclusive_date_to'],
            'position_title' => $params['position_title'],
            'department' => $params['department'],
            'monthly_salary' => $params['monthly_salary'],
            'salary' => $params['salary'] ?? null,
            'status_of_appointment' => $params['status_of_appointment'],
            'govt_service' => $params['govt_service'],
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'work_experience_id' => $insert->id,
        ];
    }

    public function getEmployeeWorkExp($employee_id)
    {
        $work_experience = $this->where('employee_id', $employee_id)->get();

        if ($work_experience->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No work experience found for this employee.',
            ];
        }

        return [
            'success' => true,
            'data' => $work_experience->toArray(),
        ];
    }

    public function updateEmployeeWorkExp($work_experience_id, array $update_set = [])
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

        $work_experience = $this->find($work_experience_id);

        if (!$work_experience) {
            return [
                'success' => false,
                'message' => 'Work experience not found.',
            ];
        }

        $work_experience->update($update_set);

        return [
            'success' => true,
            'message' => 'Work experience updated successfully.',
        ];
    }
}
