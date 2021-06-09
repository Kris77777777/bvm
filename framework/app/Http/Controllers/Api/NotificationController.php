<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Notification\CustomerListNotificationResource;
use App\Http\Resources\Notification\DriverListNotificationResource;
use App\Model\Customer;
use App\Model\Driver;
use App\Model\NotificationUser;
use Exception;
use DB;

class NotificationController extends ApiController
{
    public function list()
    {
        try {
            $this->getParams();
            $notifications = NotificationUser::listForDriver($this->params);

            return $this->ok([
                'list' => DriverListNotificationResource::collection($notifications['list']),
                'total' => $notifications['total']
            ]);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function read($not_id)
    {
        try {
            NotificationUser::ownerDriver()
                        ->where('not_id', $not_id)
                        ->update(['read' => true]);

            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function countUnread()
    {
        try {
            $unread_count = NotificationUser::ownerDriver()
                        ->whereNull('read')
                        ->orWhere('read', false)
                        ->count();

            return $this->ok($unread_count);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
