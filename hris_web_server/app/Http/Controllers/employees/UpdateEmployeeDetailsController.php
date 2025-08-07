<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesPersonalInfo;
use App\Models\EmployeesFamilyBg;
use App\Models\EmployeesChildren;
use App\Models\EmployeesEducBg;
use App\Models\EmployeesCivilService;
use App\Models\EmployeesWorkExp;
use App\Models\EmployeesOtherFiles;

class UpdateEmployeeDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
        try {
            $this->start_transact();

            $post = $request->all();

            $validator = validate($post, [
                'personal_info' => 'required|array',
                'family_bg' => 'required|array',
                'educ_bg' => 'required|array',
                'civil_service' => 'required|array',
                'work_exp' => 'required|array',
                'target_employee_id' => 'required',
            ]);

            if (!$validator['success']) {
                throw new \Exception($validator['message']);
            }

            write_log('post -> ' . json_encode($post, true));

            $target_employee_id = $post['target_employee_id'];

            $EmployeesPersonalInfo = new EmployeesPersonalInfo();
            $personal_info = $post['personal_info'];

            if ($request->hasFile('personal_info.e_signature')) {
                $uploadESignature = file_upload([
                    'uploaded_file' => $request->file('personal_info.e_signature'),
                    'file_prefix' => 'e_signature',
                    'upload_path' => E_SIGNATURE_IMAGE_UPLOAD_PATH,
                ]);

                if (!$uploadESignature['success']) {
                    throw new \Exception('Failed to upload valid ID');
                }

                $personal_info['e_signature_id'] = $uploadESignature['content_id'];
            }

            $updatePersonalInfo = $EmployeesPersonalInfo->updateEmployeeDetails($target_employee_id, $personal_info);
            if (!isset($updatePersonalInfo['success']) || !$updatePersonalInfo['success']) {
                throw new \Exception('Something went wrong while updating personal info.: ' . $updatePersonalInfo['message']);
            }

            // - add employee other files
            if (isset($personal_info['other_files']) && is_array($personal_info['other_files'])) {
                $EmployeesOtherFiles = new EmployeesOtherFiles();

                foreach ($personal_info['other_files'] as $index => $uploadedFile) {
                    if ($uploadedFile instanceof \Illuminate\Http\UploadedFile) {
                        $uploadResult = file_upload([
                            'uploaded_file' => $uploadedFile,
                            'file_prefix' => 'other_file',
                            'upload_path' => EMPLOYEE_OTHER_FILES_UPLOAD_PATH,
                        ]);

                        write_log(__METHOD__ . ' uploadedFile: ' . var_export($uploadedFile, true));

                        if (!$uploadResult['success']) {
                            throw new \Exception("Failed to upload other_file[{$index}]");
                        }

                        $uploadedMediaParams = [
                            'employee_id' => $target_employee_id,
                            'media_id' => $uploadResult['content_id'],
                        ];
                        $updateEmployeesOtherFiles = $EmployeesOtherFiles->addEmployeeOtherFile($uploadedMediaParams);
                        if (!isset($updateEmployeesOtherFiles['success']) || !$updateEmployeesOtherFiles['success']) {
                            throw new \Exception('Something went wrong while updating other files.: ' . $updateEmployeesOtherFiles['message']);
                        }
                    }
                }
            }

            // - add employee family background
            $EmployeesFamilyBg = new EmployeesFamilyBg();
            $family_bg = $post['family_bg'];

            $insertFamilyBg = $EmployeesFamilyBg->updateEmployeeFamilyBg($target_employee_id, $family_bg);
            if (!isset($insertFamilyBg['success']) || !$insertFamilyBg['success']) {
                throw new \Exception('Something went wrong while updating family background.: ' . $insertFamilyBg['message']);
            }

            // - add employee children
            $EmployeesChildren = new EmployeesChildren();
            $children_id = $post['family_bg']['children_id'] ?? [DEFAULT_BLANK_VALUE];
            $children_name = $post['family_bg']['children_name'] ?? [DEFAULT_BLANK_VALUE];
            $children_date_of_birth = $post['family_bg']['children_date_of_birth'] ?? [DEFAULT_BLANK_DATE];

            foreach ($children_name as $index => $value) {
                $child_id = $children_id[$index] ?? null;

                $updateSet = [
                    'child_name' => $value,
                    'child_birthdate' => $children_date_of_birth[$index] ?? DEFAULT_BLANK_DATE,
                ];

                if (is_null($child_id)) {
                    $updateSet['employee_id'] = $target_employee_id;
                    $insertEmployeesChildren = $EmployeesChildren->addEmployeeChild($updateSet);
                } else {
                    $insertEmployeesChildren = $EmployeesChildren->updateEmployeeChild($child_id, $updateSet);
                }

                if (!isset($insertEmployeesChildren['success']) || !$insertEmployeesChildren['success']) {
                    throw new \Exception('Something went wrong while updating children details.: ' . $insertEmployeesChildren['message']);
                }
            }

            // - add employee educational background
            $EmployeesEducBg = new EmployeesEducBg();
            $educ_bg = $post['educ_bg'] ?? [
                'name_of_school' => [DEFAULT_BLANK_VALUE],
                'course' => [DEFAULT_BLANK_VALUE],
                'period_of_attendance_from' => [DEFAULT_BLANK_DATE],
                'period_of_attendance_to' => [DEFAULT_BLANK_DATE],
                'highest_level_units_earned' => [DEFAULT_BLANK_VALUE],
                'year_graduated' => [DEFAULT_BLANK_VALUE],
                'scholarship_award' => [DEFAULT_BLANK_VALUE],
                'education_type' => [EDUC_TYPE_NA],
            ];

            $name_of_schools = $educ_bg['name_of_school'];
            foreach ($name_of_schools as $index => $value) {
                $educ_bg_id = $educ_bg['id'][$index];

                $educBgUpdateSet = [
                    'name_of_school' => $value ?? DEFAULT_BLANK_VALUE,
                    'course' => $educ_bg['course'][$index] ?? DEFAULT_BLANK_VALUE,
                    'period_of_attendance_from' => $educ_bg['period_of_attendance_from'][$index] ?? DEFAULT_BLANK_DATE,
                    'period_of_attendance_to' => $educ_bg['period_of_attendance_to'][$index] ?? DEFAULT_BLANK_DATE,
                    'highest_level_units_earned' => $educ_bg['highest_level_units_earned'][$index] ?? DEFAULT_BLANK_VALUE,
                    'year_graduated' => $educ_bg['year_graduated'][$index] ?? DEFAULT_BLANK_VALUE,
                    'scholarship_award' => $educ_bg['scholarship_award'][$index] ?? DEFAULT_BLANK_VALUE,
                    'education_type' => $educ_bg['education_type'][$index] ?? EDUC_TYPE_NA,
                ];

                $insertEmployeesEducBg = $EmployeesEducBg->updateEmployeeEducation($educ_bg_id, $educBgUpdateSet);
                if (!isset($insertEmployeesEducBg['success']) || !$insertEmployeesEducBg['success']) {
                    throw new \Exception('Something went wrong while updating educational background details.: ' . $insertEmployeesEducBg['message']);
                }
            }

            // - add employee civil service
            $EmployeesCivilService = new EmployeesCivilService();
            $civil_service = $post['civil_service'] ?? [
                'career_service' => [DEFAULT_BLANK_VALUE],
                'rating' => [DEFAULT_BLANK_VALUE],
                'date_of_exam' => [DEFAULT_BLANK_DATE],
                'place_of_exam' => [DEFAULT_BLANK_VALUE],
                'license_no' => [DEFAULT_BLANK_VALUE],
                'license_date_of_validity' => [DEFAULT_BLANK_DATE],
            ];

            $career_services = $civil_service['career_service'];
            foreach ($career_services as $index => $value) {
                $civil_service_id = $civil_service['id'][$index];

                $civilServiceParams = [
                    'career_service' => $value ?? DEFAULT_BLANK_VALUE,
                    'rating' => $civil_service['rating'][$index] ?? DEFAULT_BLANK_VALUE,
                    'date_of_exam' => $civil_service['date_of_exam'][$index] ?? DEFAULT_BLANK_DATE,
                    'place_of_exam' => $civil_service['place_of_exam'][$index] ?? DEFAULT_BLANK_VALUE,
                    'license_no' => $civil_service['license_no'][$index] ?? DEFAULT_BLANK_VALUE,
                    'license_date_of_validity' => $civil_service['license_date_of_validity'][$index] ?? DEFAULT_BLANK_DATE,
                ];

                if (is_null($civil_service_id)) {
                    $civilServiceParams['employee_id'] = $target_employee_id;
                    $insertEmployeesCivilService = $EmployeesCivilService->addEmployeeCivilService($civilServiceParams);
                } else {
                    $insertEmployeesCivilService = $EmployeesCivilService->updateEmployeeCivilService($civil_service_id, $civilServiceParams);
                }

                if (!isset($insertEmployeesCivilService['success']) || !$insertEmployeesCivilService['success']) {
                    throw new \Exception('Something went wrong while updating civil service details.: ' . $insertEmployeesCivilService['message']);
                }
            }

            // - add employee work experience
            $EmployeesWorkExp = new EmployeesWorkExp();
            $work_exp = $post['work_exp'] ?? [
                'position_title' => [DEFAULT_BLANK_VALUE],
                'department' => [DEFAULT_BLANK_VALUE],
                'inclusive_date_from' => [DEFAULT_BLANK_DATE],
                'inclusive_date_to' => [DEFAULT_BLANK_DATE],
                'monthly_salary' => [DEFAULT_BLANK_VALUE],
                'salary' => [DEFAULT_BLANK_VALUE],
                'status_of_appointment' => [DEFAULT_BLANK_VALUE],
                'govt_service' => [DEFAULT_BLANK_VALUE],
            ];

            $position_titles = $work_exp['position_title'];
            foreach ($position_titles as $index => $value) {
                $work_exp_id = $work_exp['id'][$index];

                $workExpParams = [
                    'inclusive_date_from' => $work_exp['inclusive_date_from'][$index] ?? DEFAULT_BLANK_DATE,
                    'inclusive_date_to' => $work_exp['inclusive_date_to'][$index] ?? DEFAULT_BLANK_DATE,
                    'position_title' => $value ?? DEFAULT_BLANK_VALUE,
                    'department' => $work_exp['department'][$index] ?? DEFAULT_BLANK_VALUE,
                    'monthly_salary' => $work_exp['monthly_salary'][$index] ?? DEFAULT_BLANK_VALUE,
                    'salary' => $work_exp['salary'][$index] ?? DEFAULT_BLANK_VALUE,
                    'status_of_appointment' => $work_exp['status_of_appointment'][$index] ?? DEFAULT_BLANK_VALUE,
                    'govt_service' => $work_exp['govt_service'][$index] ?? DEFAULT_BLANK_VALUE,
                ];

                if (is_null($work_exp_id)) {
                    $workExpParams['employee_id'] = $target_employee_id;
                    $insertEmployeesWorkExp = $EmployeesWorkExp->addEmployeeWorkExp($workExpParams);
                } else {
                    $insertEmployeesWorkExp = $EmployeesWorkExp->updateEmployeeWorkExp($work_exp_id, $workExpParams);
                }

                if (!isset($insertEmployeesWorkExp['success']) || !$insertEmployeesWorkExp['success']) {
                    throw new \Exception('Something went wrong while updating work experience details: ' . $insertEmployeesWorkExp['message']);
                }
            }

            $this->commit_transact();

            $res = [
                'message' => 'Employee details updated successfully.',
                'status' => true,
            ];
        } catch (\Exception $e) {
            $this->rollback_transact();

            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        } finally {
            $this->end_transact();
        }

        return $this->_response($res);
    }
}
