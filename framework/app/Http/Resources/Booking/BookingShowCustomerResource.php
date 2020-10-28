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

        return $this->only('id', 'status') + [
            'expected_delivery_at' => $this->expected_at,
            'booked_at' => DateLib::getMobileDateTimeString($this->created_at),
            'booking_code' => '# ' . sprintf("%06d", $this->id),
            'orders' => $orders->map(function ($order) {
                return $order->only('id', 'status') + [
//                    'location' => $order->customer_location->address,
                    'product' => $order->product->name,
                    'product_amount' => $order->amount ?? Compartment::withTrashed()->find($order->compartment_id)->amount,
                    'product_image' =>$order->product->image ? url('uploads/'. $order->product->image) : null,
                    'station' => $order->customer_location->station->name,
                    'driver' => $order->delivery->vehicle->driver->driver->name ?? '',
                    'driver_phone_number' =>$order->delivery->vehicle->driver->driver->phone_number ?? '',
                    'vehicle_type'=>$order->delivery->vehicle->type ?? '',
                    'license_plate' =>$order->delivery->vehicle->license_plate ?? '',
                    'vehicle_capacity' => $order->delivery->vehicle->compartments->pluck('amount')->sum(),
                    'delivery_status' => $order->delivery->status ?? '',
                    'waiting_date' => DateLib::getMobileDateTimeString($order->delivery->created_at),
                    'start_date' => $order->start_date,
                    'approaching_date' => $order->approaching_date,
                    'arrive_date' => $order->arrive_date,
                    'discharge_date' => $order->discharge_date,
                    'finish_date' => $order->finish_date
                ];
            })
        ];
    }
}
