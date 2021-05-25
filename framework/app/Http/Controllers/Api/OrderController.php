<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use App\Model\Order;
use App\Model\Driver;
use App\Model\Customer;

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
            DB::commit();

            return $this->ok('');
        }catch(Exception $e) {

            return $this->fail($e->getMessage(), 500);
        }
    }
}
