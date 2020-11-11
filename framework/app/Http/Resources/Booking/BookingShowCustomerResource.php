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
            'booked_date' => DateLib::getMobileDateTimeString($this->created_at),
            'booking_code' => '# ' . sprintf("%06d", $this->id),
            'orders' => $orders->map(function ($order) {
                // dd($order->compartment->vehicle);
                return $order->only('id', 'status') + [
                    
//                    'location' => $order->customer_location->address,
                    'product' => $order->product->name,
                    'product_amount' => $order->amount ?? Compartment::withTrashed()->find($order->compartment_id)->amount,
                    'product_image' =>$order->product->image ? url('uploads/'. $order->product->image) : null,
                    'station' => $order->customer_location->station->name,
                    'driver' => $order->compartment->vehicle->driver->driver->name ?? '',
                    'driver_phone_number' =>$order->compartment->vehicle->driver->driver->phone_number ?? '',
                    'vehicle_type'=>$order->compartment->vehicle->types->displayname ?? '',
                    'license_plate' =>$order->compartment->vehicle->license_plate ?? '',
                    'vehicle_capacity' => $order->compartment->vehicle->compartments->sum('amount') ?? '',
                    'delivery_status' => $order->delivery->status ?? 'pending',
                    'waiting_date' => DateLib::getMobileDateTimeString($order->created_at) ?? null,
                    'start_date' => $order->start_date ?? null,
                    'approaching_date' => $order->approaching_date ?? null,
                    'arrive_date' => $order->arrive_date ?? null,
                    'discharge_date' => $order->discharge_date ?? null,
                    'finish_date' => $order->finish_date ?? null,
                ];
            })
        ];
    }
}
