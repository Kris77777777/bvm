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
    // public function listCustomer()
    // {
    //     try {
    //         $this->getParams();

    //         return $this->ok(CustomerListNotificationResource::collection(NotificationUser::listCustomer($this->params)));
    //     } catch (Exception $e) {
    //         report($e);
    //         return $this->fail($e->getMessage(), 500);
    //     }
    // }

    // public function readCustomer($not_id)
    // {
    //     try {
    //         NotificationUser::owner(Customer::class)->where('not_id', $not_id)->update(['read' => 1]);

    //         return $this->ok('');
    //     } catch (Exception $e) {
    //         report($e);
    //         return $this->fail($e->getMessage(), 500);
    //     }
    // }

    public function list()
    {
        try {
            $this->getParams();
            $notifications = NotificationUser::listDriver($this->params);

            return $this->ok(DriverListNotificationResource::collection($notifications));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function readDriver($not_id)
    {
        try {
            NotificationUser::owner(Driver::class)->where('not_id', $not_id)->update(['read' => 1]);

            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
