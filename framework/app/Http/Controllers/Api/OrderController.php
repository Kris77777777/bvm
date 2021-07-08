<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Order;
use App\Model\Driver;
use App\Model\Station;
use App\Model\Customer;
use App\Model\Delivery;
use App\Core\NotificationLib;
use App\Model\DriverLogsModel;

class OrderController extends ApiController
{
    public function confirmArrive($delivery_id, $station_id)
    {
        try{
            DB::beginTransaction();
            $orders = Order::whereStatus(config('order.status.in_progress'))
                    ->where('delivery_id', $delivery_id)
                    ->where('customer_location_id', $station_id)
                    ->ownerDriver()
                    ->get();

            if(!filled($orders)) return $this->fail('Station not found');

            foreach($orders as $order) {
                $order->update([
                    'status' => config('order.status.arrived'),
                    'arrive_date' => now()
                ]);

                $order->trackings()->create([
                    'user_id' => auth()->user()->id,
                    'user_type' => Driver::class,
                    'message' => 'order.arrived',
                    'note' => request('note')
                ]);
            }

            DriverLogsModel::create([
                'driver_id' => auth()->user()->id,
                'vehicle_id' => Delivery::find($delivery_id)->vehicle_id ?? null,
                'from_type_id' => $delivery_id,
                'from_type' => Delivery::class,
                'date' => Carbon::now(),
                'description' => replaceAttributes(config('driver_log.template.arrive_station'), [
                    ':driver_name' => auth()->user()->name,
                    ':station_name' => Station::find($station_id)->name ?? '',
                    ':delivery_id' => $delivery_id
                ])
            ]);

            //Send notification
            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.arrive_station.title')
                    ],
                    'message' => [
                        'en' => config('notification.template.en.arrive_station.content')
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery_id);
            }
            DB::commit();

            return $this->ok('');
        }catch(Exception $e) {

            return $this->fail($e->getMessage(), 500);
        }
    }

    public function confirmDropOff($delivery_id, $station_id)
    {
        try{
            DB::beginTransaction();
            $orders = Order::whereStatus(config('order.status.arrived'))
                    ->where('delivery_id', $delivery_id)
                    ->where('customer_location_id', $station_id)
                    ->ownerDriver()
                    ->get();

            if(!filled($orders)) return $this->fail('Station not found');

            foreach($orders as $order) {
                $order->update([
                    'status' => config('order.status.drop_off'),
                    'drop_off_date' => now()
                ]);

                $order->trackings()->create([
                    'user_id' => auth()->user()->id,
                    'user_type' => Driver::class,
                    'message' => 'order.drop_off',
                    'note' => request('note')
                ]);
            }

            DriverLogsModel::create([
                'driver_id' => auth()->user()->id,
                'vehicle_id' => Delivery::find($delivery_id)->vehicle_id ?? null,
                'from_type_id' => $delivery_id,
                'from_type' => Delivery::class,
                'date' => Carbon::now(),
                'description' => replaceAttributes(config('driver_log.template.offload'), [
                    ':driver_name' => auth()->user()->name,
                    ':station_name' => Station::find($station_id)->name ?? '',
                    ':delivery_id' => $delivery_id
                ])
            ]);

            //Send notification
            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.offload.title')
                    ],
                    'message' => [
                        'en' => config('notification.template.en.offload.content')
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery_id);
            }
            DB::commit();

            return $this->ok('');
        }catch(Exception $e) {

            return $this->fail($e->getMessage(), 500);
        }
    }

    public function confirmComplete($delivery_id, $station_id)
    {
        try{
            DB::beginTransaction();
            $orders = Order::whereStatus(config('order.status.drop_off'))
                    ->where('delivery_id', $delivery_id)
                    ->where('customer_location_id', $station_id)
                    ->ownerDriver()
                    ->get();

            if(!$orders) return $this->fail('Station not found');

            foreach($orders as $order) {
                $order->update([
                    'status' => config('order.status.completed'),
                    'finish_date' => now()
                ]);

                $order->trackings()->create([
                    'user_id' => auth()->user()->id,
                    'user_type' => Driver::class,
                    'message' => 'order.completed',
                    'note' => request('note')
                ]);
            }

            DriverLogsModel::create([
                'driver_id' => auth()->user()->id,
                'vehicle_id' => Delivery::find($delivery_id)->vehicle_id ?? null,
                'from_type_id' => $delivery_id,
                'from_type' => Delivery::class,
                'date' => Carbon::now(),
                'description' => replaceAttributes(config('driver_log.template.complete_offload'), [
                    ':driver_name' => auth()->user()->name,
                    ':station_name' => Station::find($station_id)->name ?? '',
                    ':delivery_id' => $delivery_id
                ])
            ]);

            //Send notification
            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.complete_offload.title')
                    ],
                    'message' => [
                        'en' => config('notification.template.en.complete_offload.content')
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery_id);
            }
            DB::commit();

            return $this->ok('');
        }catch(Exception $e) {

            return $this->fail($e->getMessage(), 500);
        }
    }
}
