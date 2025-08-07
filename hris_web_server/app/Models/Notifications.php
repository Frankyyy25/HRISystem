<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Notifications extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'source_user_id',
        'target_user_id',
        'title',
        'body',
        'type',
        'read_flg',
        'delete_flg',
        'read_at',
    ];

    public function createNotification(array $params = [])
    {
        $validator = validate($params, [
            'source_user_id' => 'required|exists:users,id',
            'target_user_id' => 'nullable|exists:users,id',
            'title' => 'nullable|string|max:255',
            'body' => 'nullable|string|max:255',
            'type' => 'required|integer',
            'read_flg' => 'nullable|in:0,1',
            'delete_flg' => 'nullable|in:0,1',
        ]);

        if (!$validator['success']) {
            return $validator;
        }

        $insert_data = [
            'source_user_id' => $params['source_user_id'],
            'target_user_id' => $params['target_user_id'] ?? null,
            'title' => $params['title'] ?? null,
            'body' => $params['body'] ?? null,
            'type' => $params['type'],
            'read_flg' => $params['read_flg'] ?? NOTIF_READ_FLG_NOT_READ,
            'delete_flg' => $params['delete_flg'] ?? NOT_DELETED,
        ];

        $insert = $this->create($insert_data);

        return [
            'success' => true,
            'message' => 'Notification created successfully.',
            'data' => $insert,
        ];
    }

    public function getNotifications(array $params = [])
    {
        $target_user_id = $params['target_user_id'] ?? null;
        $type = $params['type'] ?? [];
        $read_flg = $params['read_flg'] ?? NOTIF_READ_FLG_NOT_READ;
        $is_super_account = $params['is_super_account'] ?? false;

        $page = $params['page'] ?? 1;
        $offset = ($page - 1) * 10;
        $limit = $params['limit'] ?? DEFAULT_RESULT_LIMIT;

        $baseQuery = $this
            ->select(
                'id as notif_id',
                'source_user_id',
                'target_user_id',
                'title',
                'body',
                'type',
                'read_flg',
                'created_at as notif_date_time',
            )
            ->where('delete_flg', NOT_DELETED)
            ->where('read_flg', $read_flg);

        if (!$is_super_account && !is_null($target_user_id)) {
            $baseQuery->where('target_user_id', $target_user_id);
        }

        if (!$is_super_account && !empty($type)) {
            $baseQuery->whereIn('type', $type);
        }

        // Clone base query for union
        $first = (clone $baseQuery)->toBase(); // convert to query builder
        $second = null;

        if ($is_super_account) {
            $second = $this
                ->select(
                    'id as notif_id',
                    'source_user_id',
                    'target_user_id',
                    'title',
                    'body',
                    'type',
                    'read_flg',
                    'created_at as notif_date_time',
                )
                ->where('delete_flg', NOT_DELETED)
                ->where('read_flg', $read_flg)
                ->where('target_user_id', $target_user_id)
                ->whereIn('type', $type)
                ->toBase();
        }

        // Final query
        $query = $second ? $first->union($second) : $first;

        $result = DB::table(DB::raw("({$query->toSql()}) as sub"))
            ->mergeBindings($query)
            // ->orderByDesc('sub.created_at')
            ->offset($offset)
            ->limit($limit + 1)
            ->get();

        $has_next = false;

        if ($result->count() > $limit) {
            $has_next = true;
            $result->pop();
        }

        return [
            'success' => true,
            'data' => $result,
            'has_next' => $has_next,
        ];
    }

    public function getNotifDateTimeAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('M. d, Y h:i A') : null;
    }
}
