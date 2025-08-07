<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesOtherFiles extends Model
{
    use HasFactory;

    protected $table = 'employees_other_files';

    protected $fillable = [
        'employee_id',
        'media_id',
    ];

    public function addEmployeeOtherFile(array $params = [])
    {
        $validator = validate($params, [
            'employee_id' => 'required|exists:employees_personal_info,id',
            'media_id' => 'required|exists:media_contents,id',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'employee_id' => $params['employee_id'],
            'media_id' => $params['media_id'],
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'other_file_id' => $insert->id,
        ];
    }

    public function getEmployeeOtherFiles(int $employee_id)
    {
        $validator = validate(['employee_id' => $employee_id], [
            'employee_id' => 'required',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $result = $this
            ->select(
                'employees_other_files.id as file_id',
                'media_contents.file_name as file_name'
            )
            ->join('media_contents', 'media_contents.id', '=', 'employees_other_files.media_id')
            ->where('employee_id', $employee_id)
            ->get();

        return [
            'success' => true,
            'data' => $result,
        ];
    }

    public function getFileDetails(array $params = [])
    {
        $validator = validate($params, [
            'file_id' => 'required|exists:employees_other_files,id',
            'employee_id' => 'nullable|exists:employees_personal_info,id',
        ]);
        if (!$validator['success']) {
            return $validator;
        }

        $file_id = $params['file_id'] ?? null;
        $employee_id = $params['employee_id'] ?? null;

        $query = $this
            ->select(
                'employees_other_files.id as file_id',
                'employee_id',
                'media_id',
                'media_contents.file_name as media_file_name'
            )
            ->where('employees_other_files.id', $file_id)
            ->join('media_contents', 'media_contents.id', '=', 'employees_other_files.media_id');

        if (!is_null($employee_id)) {
            $query->where('employee_id', $employee_id);
        }

        $result = $query->first();

        if (!$result) {
            return [
                'success' => false,
                'message' => 'File not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $result->toArray(),
        ];
    }

    public function deleteOtherFile($file_id)
    {
        $validator = validate(['file_id' => $file_id], [
            'file_id' => 'required',
        ]);
        if (!$validator['success']) {
            return $validator;
        }

        $file = $this->find($file_id);

        if (!$file) {
            return [
                'success' => false,
                'message' => 'File not found.',
            ];
        }

        $file->delete();

        return [
            'success' => true,
            'message' => 'File deleted successfully.',
        ];
    }

    public function getFileNameAttribute($value)
    {
        return $value ? asset(EMPLOYEE_OTHER_FILES_UPLOAD_RELATIVE_PATH . $value) : null;
    }
}
