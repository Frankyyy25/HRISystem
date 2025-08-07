<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeesPersonalInfo;

class GetEmployeeBasicDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
        try {
            $post = $request->all();

            $validator = validate($post, [
                'target_employee_id' => 'required',
            ]);
            if (!$validator['success']) {
                throw new \Exception($validator['message']);
            }

            $target_employee_id = $post['target_employee_id'];

            $result = (new EmployeesPersonalInfo())->getEmployeeDetails($target_employee_id);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $res = [
                'data' => $result['data'],
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return $this->_response($res);
    }
}
