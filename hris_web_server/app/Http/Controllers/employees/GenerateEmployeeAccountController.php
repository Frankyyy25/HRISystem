<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\EmployeesPersonalInfo;
use App\Models\LoginTokens;
use Illuminate\Support\Facades\Mail;

class GenerateEmployeeAccountController extends Controller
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
                'employee_id' => 'required',
                'type' => 'required|in:1,2,3',
            ]);
            if (!$validator['success']) {
                throw new \Exception($validator['message']);
            }

            $employee_id = $post['employee_id'];
            $account_type = $post['type'];

            // - get employee details
            $employeeDetailsResult = (new EmployeesPersonalInfo())->getEmployeeDetails($employee_id);
            if (!$employeeDetailsResult['success']) {
                throw new \Exception($employeeDetailsResult['message']);
            }
            $employeeDetails = $employeeDetailsResult['data'];

            $email_address = $employeeDetails['email_address'];
            $surname = ucfirst($employeeDetails['surname']);
            $date_of_birth = $employeeDetails['date_of_birth'];

            // - create password
            $password = "{$surname}@{$date_of_birth}!";

            $params = [
                'employee_id' => $employee_id,
                'account_type' => $account_type,
                'email' => $email_address,
                'password' => $password,
            ];

            $result = (new Users())->createUser($params);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $user_id = $result['user_id'];
            // - create login token
            $loginTokenResult = (new LoginTokens())->createToken($user_id);
            if (!$loginTokenResult['success']) {
                throw new \Exception($loginTokenResult['message']);
            }

            $mailBody = "Your HRIS Account has been created successfully \n\n";
            $mailBody .= "To access your account, please use the following credentials:\n";
            $mailBody .= "Email: {$email_address}\n";
            $mailBody .= "your password is combination of your Last name + your birth date example format: <b>Cruz@1997-01-14!</b>\n\n";
            $mailBody .= "Please change your password after logging in for the first time.\n\n";
            $mailBody .= "If you have any questions or need assistance, please feel free to reach out the HR or IT department.\n\n";
            $mailBody .= "Thank you.\n";

            Mail::raw($mailBody, function ($message) use ($email_address) {
                $message->to($email_address)
                    ->subject('HRIS Account Created');
            });

            $this->commit_transact();
            $res = [
                'status' => true,
                'message' => 'Account successfully generated.',
            ];
        } catch (\Exception $e) {
            $this->rollback_transact();

            $res = [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        } finally {
            $this->end_transact();
        }

        return $this->_response($res);
    }
}
