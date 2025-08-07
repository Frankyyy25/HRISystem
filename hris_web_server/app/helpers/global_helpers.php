<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\MediaContents;
use Illuminate\Support\Facades\Storage;

if (!function_exists('date_to_string')) {
    function date_to_string($date, $is_date_time = false, $separator = false)
    {
        if (empty($date) || !isset($date)) return null;

        if ($is_date_time) {
            if ($separator) {
                return date("M. d, Y|h:i:s A", strtotime($date));
            }

            return date("M. d, Y h:i:s A", strtotime($date));
        }
        return date("M. d, Y", strtotime($date));
    }
}

if (!function_exists('write_log')) {
    function write_log($message = null, $type = 'info')
    {
        if (empty($message) || !isset($message)) return null;

        switch ($type) {
            case 'info':
                Log::info($message);
                break;
            case 'error':
                Log::error($message);
                break;
            case 'warning':
                Log::warning($message);
                break;
            case 'debug':
                Log::debug($message);
                break;
            default:
                Log::info($message);
                break;
        }
    }
}

if (!function_exists('generate_num')) {
    function generate_num($strength = 4)
    {
        $permitted_chars = '0123456789';
        $input_length = strlen($permitted_chars);
        $random_string = '';
        for ($i = 0; $i < $strength; $i++) {
            $random_character = $permitted_chars[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return $random_string;
    }
}


if (!function_exists('generate_code')) {
    function generate_code($strength = 20)
    {
        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $input_length = strlen($permitted_chars);
        $random_string = '';
        for ($i = 0; $i < $strength; $i++) {
            $random_character = $permitted_chars[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return strtolower($random_string);
    }
}

/**
 * @author eduardo omega
 * @param array $result
 * @description format results to string formats
 * @return array
 */

if (!function_exists('genUniqueID')) {
    function genUniqueID($length = 10)
    {
        $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        $uniqueId = "";
        for ($i = 0; $i < $length; $i++) {
            $randomIndex = rand(0, strlen($characters) - 1);
            $uniqueId .= $characters[$randomIndex];
        }
        return $uniqueId;
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($timestamp)
    {
        $givenTime = new DateTime($timestamp);
        $currentTime = new DateTime();

        $interval = $currentTime->diff($givenTime);

        $hours = ($interval->days * 24) + $interval->h;
        $minutes = ($hours * 60) + $interval->i;

        if ($minutes < 60) {
            return $minutes . ($minutes == 1 ? ' min' : ' mins');
        } elseif ($hours < 24) {
            return $hours . ($hours == 1 ? ' hr' : ' hrs');
        } else {
            $days = $interval->days;
            return $days . ($days == 1 ? ' day' : ' days');
        }
    }
}

if (!function_exists('file_upload')) {
    function file_upload(array $params = [])
    {
        $validator = validate($params, [
            'uploaded_file' => 'required|file',
            'file_prefix' => 'required|string',
            'upload_path' => 'required|string',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        try {
            $uploaded_file = $params['uploaded_file'];
            $file_prefix = $params['file_prefix'];
            $upload_path = $params['upload_path'];

            $time_now = time();
            $random = rand(1000, 9999);
            $file_ext = $uploaded_file->getClientOriginalExtension();

            $file_name = "{$file_prefix}_{$time_now}_{$random}.{$file_ext}";
            $uploaded_file->storeAs($upload_path, $file_name, "public");

            $media = (new MediaContents)->createMedia([
                'file' => $uploaded_file,
                'file_name' => $file_name,
            ]);

            if (!$media['success']) {
                throw new \Exception("Failed to file image");
            }

            $res = [
                'success' => true,
                'content_id' =>  $media['content_id'],
            ];
        } catch (\Exception $e) {
            $res = [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }

        return $res;
    }
}

if (!function_exists('validate')) {
    function validate($params = [], $rules = [])
    {
        if (empty($params) || !isset($params)) {
            return [
                'success' => false,
                'message' => 'Invalid parameters'
            ];
        }

        $validator = Validator::make($params, $rules);
        if ($validator->fails()) {
            return [
                'success' => false,
                'message' => $validator->errors()->first()
            ];
        }

        return [
            'success' => true
        ];
    }
}

if (!function_exists('truncateText')) {
    function truncateText($text, $length = 50)
    {
        if (strlen($text) > $length) {
            return substr($text, 0, $length) . '...';
        }
        return $text;
    }
}

if (!function_exists('getDaysBetween')) {
    function getDaysBetween($starDate, $endDate)
    {
        if (empty($starDate) || empty($endDate)) {
            return 0;
        }

        $start = Carbon::parse($starDate);
        $end = Carbon::parse($endDate);

        return $start->diffInDays($end);
    }
}

if (!function_exists('getNotifParams')) {
    function getNotifParams($notif_type, $custom_params = [])
    {
        $employee_id = $custom_params['employee_id'] ?? null;
        $from_date = $custom_params['from_date'] ?? null;
        $to_date = $custom_params['to_date'] ?? null;
        $account_type = $custom_params['account_type'] ?? null;

        switch ($notif_type) {
            case NOTIF_TYPE_LEAVE_REQUEST_APPLICATION:
                return [
                    'title' => 'New Leave Request',
                    'body' => "A new leave request has been submitted by employee ID: {$employee_id}",
                    'type' => NOTIF_TYPE_LEAVE_REQUEST_APPLICATION,
                ];
            case NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED:
                return [
                    'title' => 'Leave Request Approved',
                    'body' => "Your leave request from " . date_to_string($from_date) . " to " . date_to_string($to_date) . " has been approved.",
                    'type' => NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED,
                ];
            case NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_DECLINED:
                return [
                    'title' => 'Leave Request Declined',
                    'body' => "Your leave request from " . date_to_string($from_date) . " to " . date_to_string($to_date) . " has been declined.",
                    'type' => NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_DECLINED,
                ];
            case NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED_HR:
                return [
                    'title' => 'Leave Request Approved for HR',
                    'body' => "A leave request has been approved by admin/mayor for employee ID: {$employee_id}",
                    'type' => NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED_HR,
                ];
            case NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS:
                if ($account_type == ACCOUNT_TYPE_HEAD_ADMIN) {
                    return [];
                }

                $type = $account_type == ACCOUNT_TYPE_ADMIN
                    ? NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS_DEPT_HEAD
                    : ($account_type == ACCOUNT_TYPE_DEPT_HEAD
                        ? NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS_CITY_ADMIN_MAYOR
                        : null);

                return [
                    'title' => 'Leave Request Approved in Process',
                    'body' => "You have a new leave request that needs your approval.",
                    'type' => $type,
                ];

            default:
                return [];
        }
    }
}

if (!function_exists('unlink_file')) {
    function unlink_file($file_path)
    {
        if (empty($file_path) || !isset($file_path)) {
            return [
                'success' => false,
                'message' => 'File path is required.'
            ];
        }

        try {
            if (Storage::disk(name: 'public')->exists($file_path)) {
                Storage::disk('public')->delete($file_path);
                return [
                    'success' => true,
                    'message' => 'File deleted successfully.'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'File does not exist.'
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
