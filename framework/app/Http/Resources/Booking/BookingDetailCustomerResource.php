<?php

namespace App\Http\Resources\Booking;

use App\Model\Compartment;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingDetailCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
         return $this->only('id')+[
                    'seal_number' =>$this->delivery->seal_number,
                    'warehouse_export_card' =>$this->delivery->warehouse_export_card,
                    'customer_code' =>$this->customer_location->customer->customer_no,
                    'location' => $this->customer_location->station->name,
                    'delivery_date' =>$this->delivery->delivery_date,
                    'driver' => $this->delivery->vehicle->driver->driver->name,
                    'driver_phone_number' =>$this->delivery->vehicle->driver->driver->phone_number,
                    'license_plate' =>$this->delivery->vehicle->license_plate,
                    'vehicle_type'=>$this->delivery->vehicle->type,
                    'vehicle_capacity' => $this->delivery->vehicle->compartments->pluck('amount')->sum(),
                    'product' => $this->product->name,
                    'product_image' =>$this->product->image ? url('uploads/'. $this->product->image) : null,
                    'product_amount' => $this->amount ?? Compartment::withTrashed()->find($this->compartment_id)->amount,
                 ];
    }
}
