<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesCivilService extends Model
{
    use HasFactory;

    protected $table = 'employees_civil_service';

    protected $fillable = [
        'employee_id',
        'career_service',
        'rating',
        'date_of_exam',
        'place_of_exam',
        'license_no',
        'license_date_of_validity',
    ];

    public function addEmployeeCivilService(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'career_service' => 'required|string|max:255',
            'rating' => 'nullable|string|max:255',
            'date_of_exam' => 'nullable|date',
            'place_of_exam' => 'nullable|string|max:255',
            'license_no' => 'nullable|string|max:255',
            'license_date_of_validity' => 'nullable|date',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'career_service' => $params['career_service'],
            'rating' => $params['rating'] ?? null,
            'date_of_exam' => $params['date_of_exam'] ?? null,
            'place_of_exam' => $params['place_of_exam'] ?? null,
            'license_no' => $params['license_no'] ?? null,
            'license_date_of_validity' => $params['license_date_of_validity'] ?? null,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'civil_service_id' => $insert->id,
        ];
    }

    public function getEmployeeCivilService($employee_id)
    {
        $civil_service = $this->where('employee_id', $employee_id)->get();

        if ($civil_service->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No civil service records found for this employee.',
            ];
        }

        return [
            'success' => true,
            'data' => $civil_service->toArray(),
        ];
    }

    public function updateEmployeeCivilService($civil_service_id, array $update_set = [])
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

        $civilService = $this->find($civil_service_id);
        if (!$civilService) {
            return [
                'success' => false,
                'message' => 'Civil service record not found.',
            ];
        }

        $civilService->update($update_set);

        return [
            'success' => true,
            'message' => 'Civil service record updated successfully.',
        ];
    }
}
