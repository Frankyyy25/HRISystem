<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesFamilyBg extends Model
{
    use HasFactory;

    protected $table = 'employees_family_bg';

    protected $fillable = [
        'employee_id',
        'spouse_surname',
        'spouse_name_extension',
        'spouse_first_name',
        'spouse_middle_name',
        'spouse_occupation',
        'spouse_employer_business_name',
        'spouse_business_address',
        'spouse_telephone_no',
        'fathers_surname',
        'fathers_name_extension',
        'fathers_first_name',
        'fathers_middle_name',
        'mothers_surname',
        'mothers_name_extension',
        'mothers_first_name',
        'mothers_middle_name',
    ];

    public function addEmployeeFamilyBg(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'spouse_surname' => 'nullable|string|max:255',
            'spouse_name_extension' => 'nullable|string|max:255',
            'spouse_first_name' => 'nullable|string|max:255',
            'spouse_middle_name' => 'nullable|string|max:255',
            'spouse_occupation' => 'nullable|string|max:255',
            'spouse_employer_business_name' => 'nullable|string|max:255',
            'spouse_business_address' => 'nullable|string|max:255',
            'spouse_telephone_no' => 'nullable|string|max:255',
            'fathers_surname' => 'required|string|max:255',
            'fathers_name_extension' => 'nullable|string|max:255',
            'fathers_first_name' => 'required|string|max:255',
            'fathers_middle_name' => 'nullable|string|max:255',
            'mothers_surname' => 'required|string|max:255',
            'mothers_name_extension' => 'nullable|string|max:255',
            'mothers_first_name' => 'required|string|max:255',
            'mothers_middle_name' => 'nullable|string|max:255',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'spouse_surname' => $params['spouse_surname'] ?? null,
            'spouse_name_extension' => $params['spouse_name_extension'] ?? null,
            'spouse_first_name' => $params['spouse_first_name'] ?? null,
            'spouse_middle_name' => $params['spouse_middle_name'] ?? null,
            'spouse_occupation' => $params['spouse_occupation'] ?? null,
            'spouse_employer_business_name' => $params['spouse_employer_business_name'] ?? null,
            'spouse_business_address' => $params['spouse_business_address'] ?? null,
            'spouse_telephone_no' => $params['spouse_telephone_no'] ?? null,
            'fathers_surname' => $params['fathers_surname'],
            'fathers_name_extension' => $params['fathers_name_extension'] ?? null,
            'fathers_first_name' => $params['fathers_first_name'],
            'fathers_middle_name' => $params['fathers_middle_name'] ?? null,
            'mothers_surname' => $params['mothers_surname'],
            'mothers_name_extension' => $params['mothers_name_extension'] ?? null,
            'mothers_first_name' => $params['mothers_first_name'],
            'mothers_middle_name' => $params['mothers_middle_name'] ?? null,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'family_bg_id' => $insert->id,
        ];
    }

    public function updateEmployeeFamilyBg($employee_id, array $update_set = [])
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

        $familyBg = $this->where('employee_id', $employee_id)->first();

        if (!$familyBg->exists()) {
            return [
                'success' => false,
                'message' => 'Family background not found for this employee.',
            ];
        }

        $familyBg->update($update_set);

        return [
            'success' => true,
            'message' => 'Family background updated successfully.',
        ];
    }
}
