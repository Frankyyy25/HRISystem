<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use App\Models\EmployeesPersonalInfo;
use App\Models\EmployeesEducBg;
use App\Models\EmployeesChildren;
use App\Models\EmployeesCivilService;
use App\Models\EmployeesWorkExp;
use App\Models\EmployeesOtherFiles;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

use App\Http\Requests\employees\GetEmployeeDetailsRequest;
use App\Http\Resources\employees\GetEmployeeDetailsResource;

class GetEmployeeDetailsController extends Controller
{
    /**
     * @apiResource App\Http\Resources\employees\GetEmployeeDetailsResource
     */
    #[Group(EndpointGroups::EMPLOYEES->value)]
    #[Endpoint('Get Employee Details', 'This endpoint is to retrieve the details of the employee', true)]

    public function __invoke(GetEmployeeDetailsRequest $request)
    {
        //
        try {
            $post = $request->validated();

            $is_owner_flg = false;

            if (!in_array($post['account_type'], $this->superAccounts)) {
                $post['target_employee_id'] = $post['employee_id'];
                $is_owner_flg = true;
            } else {
                if ($post['employee_id'] === $post['target_employee_id']) {
                    $is_owner_flg = true;
                }
            }

            $employee_id = $post['target_employee_id'];

            $employeeDetails = (new EmployeesPersonalInfo())->getEmployeeDetails($employee_id);
            if (!$employeeDetails['success']) {
                throw new \Exception($employeeDetails['message']);
            }
            $employeeDetailsData = $employeeDetails['data'];

            $employeeChildren = (new EmployeesChildren())->getEmployeeChildren($employee_id);
            if (!$employeeChildren['success']) {
                throw new \Exception($employeeChildren['message']);
            }
            $employeeChildrenData = $employeeChildren['data'];


            $educationDetails = (new EmployeesEducBg())->getEmployeeEducDetails($employee_id);
            if (!$educationDetails['success']) {
                throw new \Exception($educationDetails['message']);
            }
            $educationDetailsData = $educationDetails['data'];

            $civilServiceDetails = (new EmployeesCivilService())->getEmployeeCivilService($employee_id);
            if (!$civilServiceDetails['success']) {
                throw new \Exception($civilServiceDetails['message']);
            }
            $civilServiceDetailsData = $civilServiceDetails['data'];

            $workExperienceDetails = (new EmployeesWorkExp())->getEmployeeWorkExp($employee_id);
            if (!$workExperienceDetails['success']) {
                throw new \Exception($workExperienceDetails['message']);
            }
            $workExperienceDetailsData = $workExperienceDetails['data'];

            // Get other files
            $otherFiles = (new EmployeesOtherFiles())->getEmployeeOtherFiles($employee_id);
            if (!$otherFiles['success']) {
                throw new \Exception($otherFiles['message']);
            }
            $otherFilesData = $otherFiles['data'];

            $result = $this->formatResponse([
                'employee_details' => $employeeDetailsData,
                'children_details' => $employeeChildrenData,
                'education_details' => $educationDetailsData,
                'civil_service_details' => $civilServiceDetailsData,
                'work_experience_details' => $workExperienceDetailsData,
                'other_files' => $otherFilesData,
            ]);

            $res = [
                'data' => $result,
                'status' => true,
                'is_owner_flg' => $is_owner_flg,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetEmployeeDetailsResource($res);
    }

    private function formatResponse(array $params = [])
    {
        $employee_details = $params['employee_details'];
        $children_details = $params['children_details'] ?? [];
        $education_details = $params['education_details'] ?? [];
        $civil_service_details = $params['civil_service_details'] ?? [];
        $work_experience_details = $params['work_experience_details'] ?? [];
        $other_files = $params['other_files'] ?? [];

        $result = [];

        $result['employee_id'] = $employee_details['employee_id'];
        $result['employee_details'] = [
            'first_name' => $employee_details['first_name'],
            'middle_name' => $employee_details['middle_name'],
            'surname' => $employee_details['surname'],
            'name_extension' => $employee_details['name_extension'],
            'date_of_birth' => $employee_details['date_of_birth'],
            'place_of_birth' => $employee_details['place_of_birth'],
            'sex' => $employee_details['sex'],
            'civil_status' => $employee_details['civil_status'],
            'height' => $employee_details['height'],
            'weight' => $employee_details['weight'],
            'blood_type' => $employee_details['blood_type'],
            'gsis_id_no' => $employee_details['gsis_id_no'],
            'pag_ibig_id_no' => $employee_details['pag_ibig_id_no'],
            'philhealth_no' => $employee_details['philhealth_no'],
            'sss_no' => $employee_details['sss_no'],
            'tin_no' => $employee_details['tin_no'],
            'agency_employee_no' => $employee_details['agency_employee_no'],
            'citizenship_country' => $employee_details['citizenship_country'],
            'citizenship' => $employee_details['citizenship'],
            'residential_address' => $employee_details['residential_address'],
            'residential_address_zip_code' => $employee_details['residential_address_zip_code'],
            'permanent_address' => $employee_details['permanent_address'],
            'permanent_address_zip_code' => $employee_details['permanent_address_zip_code'],
            'telephone_no' => $employee_details['telephone_no'],
            'mobile_no' => $employee_details['mobile_no'],
            'email_address' => $employee_details['email_address'],
            'e_signature_image' => $employee_details['e_signature_image'],
            'position' => $employee_details['position'],
            'department' => $employee_details['department'],
        ];

        $result['family_background'] = [
            'spouse_surname' => $employee_details['spouse_surname'],
            'spouse_name_extension' => $employee_details['spouse_name_extension'],
            'spouse_first_name' => $employee_details['spouse_first_name'],
            'spouse_middle_name' => $employee_details['spouse_middle_name'],
            'spouse_occupation' => $employee_details['spouse_occupation'],
            'spouse_employer_business_name' => $employee_details['spouse_employer_business_name'],
            'spouse_business_address' => $employee_details['spouse_business_address'],
            'spouse_telephone_no' => $employee_details['spouse_telephone_no'],
            'fathers_surname' => $employee_details['fathers_surname'],
            'fathers_name_extension' => $employee_details['fathers_name_extension'],
            'fathers_first_name' => $employee_details['fathers_first_name'],
            'fathers_middle_name' => $employee_details['fathers_middle_name'],
            'mothers_surname' => $employee_details['mothers_surname'],
            'mothers_name_extension' => $employee_details['mothers_name_extension'],
            'mothers_first_name' => $employee_details['mothers_first_name'],
            'mothers_middle_name' => $employee_details['mothers_middle_name'],
        ];
        if (!empty($children_details)) {
            foreach ($children_details as &$child) {
                unset($child['employee_id']);
                unset($child['created_at']);
                unset($child['updated_at']);
            }
        }
        $result['family_background']['children'] = $children_details;


        if (!empty($education_details)) {
            foreach ($education_details as &$row) {
                unset($row['employee_id']);
                unset($row['created_at']);
                unset($row['updated_at']);
            }
        }
        $result['education_background'] = $education_details;

        if (!empty($civil_service_details)) {
            foreach ($civil_service_details as &$row) {
                unset($row['employee_id']);
                unset($row['created_at']);
                unset($row['updated_at']);
            }
        }
        $result['civil_service'] = $civil_service_details;

        if (!empty($work_experience_details)) {
            foreach ($work_experience_details as &$row) {
                unset($row['employee_id']);
                unset($row['created_at']);
                unset($row['updated_at']);
            }
        }
        $result['work_experience'] = $work_experience_details;

        $result['other_files'] = $other_files;

        return $result;
    }
}
