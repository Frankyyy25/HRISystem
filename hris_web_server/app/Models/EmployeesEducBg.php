<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesEducBg extends Model
{
    use HasFactory;

    protected $table = 'employees_educ_bg';

    protected $fillable = [
        'employee_id',
        'name_of_school',
        'course',
        'period_of_attendance_from',
        'period_of_attendance_to',
        'highest_level_units_earned',
        'year_graduated',
        'scholarship_award',
        'education_type',
    ];

    public function addEmployeeEducation(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'name_of_school' => 'required|string|max:255',
            'course' => 'nullable|string|max:255',
            'period_of_attendance_from' => 'nullable|date',
            'period_of_attendance_to' => 'nullable|date',
            'highest_level_units_earned' => 'nullable|string|max:255',
            'year_graduated' => 'nullable|string|max:255',
            'scholarship_award' => 'nullable|string|max:255',
            'education_type' => 'required|integer|in:1,2,3,4,5',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'name_of_school' => $params['name_of_school'],
            'course' => $params['course'] ?? null,
            'period_of_attendance_from' => $params['period_of_attendance_from'] ?? DEFAULT_BLANK_DATE,
            'period_of_attendance_to' => $params['period_of_attendance_to'] ?? DEFAULT_BLANK_DATE,
            'highest_level_units_earned' => $params['highest_level_units_earned'] ?? null,
            'year_graduated' => $params['year_graduated'] ?? null,
            'scholarship_award' => $params['scholarship_award'] ?? null,
            'education_type' => $params['education_type'],
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'education_id' => $insert->id,
        ];
    }

    public function getEmployeeEducDetails($employee_id)
    {
        $validator = validate(['employee_id' => $employee_id], [
            'employee_id' => 'required|exists:employees_personal_info,id',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $educDetails = $this->where('employee_id', $employee_id)->get();

        return [
            'success' => true,
            'data' => $educDetails->toArray(),
        ];
    }

    public function updateEmployeeEducation($educ_id, array $update_set = [])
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

        $educBg = $this->find($educ_id);
        if (!$educBg) {
            return [
                'success' => false,
                'message' => 'Educational background not found.',
            ];
        }

        $educBg->update($update_set);

        return [
            'success' => true,
            'message' => 'Educational background updated successfully.',
        ];
    }
}
