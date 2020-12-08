<?php

namespace App\Http\Controllers\Api;

use App\Model\Order;
use App\Model\Driver;
use App\Model\Customer;

class OrderController extends ApiController
{
    public function arriveDriver($id)
    {
        $order = Order::whereIn('status', ['in_progress', 'approaching'])->ownerDriver()->find($id);

        if(!$order)
            return $this->fail('Order not found');

        $order->update([
            'status' => 'arrived',
            'arrive_date' => now()
        ]);

        $order->trackings()->create([
            'user_id' => auth()->user()->id,
            'user_type' => Driver::class,
            'message' => 'order.arrived',
            'note' => request('note')
        ]);

        return $this->ok();
    }

    public function dischargeDriver($id)
    {
        $order = Order::where('status', 'arrived')->ownerDriver()->find($id);

        if(!$order)
            return $this->fail('Order not found');

        $order->update([
            'status' => 'discharged',
            'discharge_date' => now()
        ]);

        $order->trackings()->create([
            'user_id' => auth()->user()->id,
            'user_type' => Driver::class,
            'message' => 'order.discharged',
            'note' => request('note')
        ]);

        return $this->ok();
    }

    public function completeCustomer($id)
    {
        $order = Order::where('status', 'discharged')->ownerCustomer()->find($id);

        if(!$order)
            return $this->fail('Order not found');

        $order->update([
            'status' => 'completed',
            'discharge_date' => now()
        ]);

        $order->trackings()->create([
            'user_id' => auth()->user()->id,
            'user_type' => Customer::class,
            'message' => 'order.completed',
            'note' => request('note')
        ]);

        return $this->ok();
    }

    public function checkDischargeCustomer()
    {

    }
}
