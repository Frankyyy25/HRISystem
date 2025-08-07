<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use App\Models\Notifications;

use App\Http\Requests\common\GetNotificationsRequest;
use App\Http\Resources\common\GetNotificationsResource;

use App\Enums\EndpointGroups;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

use App\Enums\Enums\GetNotifTypes;

class GetNotificationsController extends Controller
{

    protected $generalLeavesNotif = [
        NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED,
        NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_DECLINED,
    ];

    /**
     * @apiResource App\Http\Resources\common\GetNotificationsResource
     */
    #[Group(EndpointGroups::COMMON->value)]
    #[Endpoint('Notifications lists', 'This endpoint allows the users to retrieve their notifications.', true)]
    public function __invoke(GetNotificationsRequest $request)
    {
        //
        try {
            $post = $request->validated();

            $type = $post['type'];
            $account_type = $post['account_type'];

            if ($type == GetNotifTypes::ALL->value) {
                $post['type'] = $this->getAllTypes($account_type);
            } else {
                $post['type'] = [$type];
            }

            if (in_array($account_type, $this->superAccounts)) {
                $post['is_super_account'] = true;
            }

            $post['target_user_id'] = $post['user_id'];

            write_log('post -> ' . json_encode($post, true));

            $result = (new Notifications)->getNotifications($post);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $res = [
                'data' => $result['data'],
                'has_next' => $result['has_next'],
                'status' => true,
            ];
        } catch (\Exception $e) {
            $res = [
                'message' => $e->getMessage(),
                'status' => false,
            ];
        }

        return new GetNotificationsResource($res);
    }

    private function getAllTypes($account_type)
    {
        switch ($account_type) {
            case ACCOUNT_TYPE_USER:
                return array_merge([], $this->generalLeavesNotif);
            case ACCOUNT_TYPE_ADMIN:
                return array_merge([
                    NOTIF_TYPE_LEAVE_REQUEST_APPLICATION,
                    NOTIF_TYPE_LEAVE_REQUEST_APPLICATION_APPROVED_HR,
                ], $this->generalLeavesNotif);
            case ACCOUNT_TYPE_DEPT_HEAD:
                return array_merge([
                    NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS_DEPT_HEAD,
                ], $this->generalLeavesNotif);
            case ACCOUNT_TYPE_HEAD_ADMIN:
                return array_merge([
                    NOTIF_TYPE_LEAVE_REQUEST_APRROVED_PROCESS_CITY_ADMIN_MAYOR,
                ], $this->generalLeavesNotif);
            default:
                return [];
        }
    }
}
