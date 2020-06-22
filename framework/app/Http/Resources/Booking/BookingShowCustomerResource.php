<?php

namespace App\Http\Resources\Booking;

use App\Core\DateLib;
use App\Model\Compartment;
use App\Model\Order;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingShowCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $orders = Order::with('product')->where('booking_id', $this->id)->get();

        return $this->only('id', 'status', 'note') + [
            'expected_delivery_at' => $this->expected_at,
            'booked_at' => DateLib::getMobileDateTimeString($this->created_at),
            'booking_code' => '# ' . sprintf("%06d", $this->id),
            'orders' => $orders->map(function ($order) {
                return $order->only('id', 'status', 'note') + [
                    'location' => $order->customer_location->address,
                    'product' => $order->product->name,
                    'amount' => $order->amount ?? Compartment::withTrashed()->find($order->compartment_id)->amount
                ];
            })
        ];
    }
}
