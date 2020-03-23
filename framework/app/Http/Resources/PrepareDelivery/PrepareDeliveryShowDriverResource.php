<?php

namespace App\Http\Resources\PrepareDelivery;

use App\Core\DateLib;
use App\Model\Compartment;
use App\Model\CustomerLocation;
use App\Model\Product;
use Illuminate\Http\Resources\Json\JsonResource;

class PrepareDeliveryShowDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $more_data = [];
        $total = 0;
        foreach ($this->bookings as $booking) {
            $compartment = Compartment::find($booking->pivot->prepare_delivery_compartment_id);
            $product = Product::find($booking->pivot->product_id);
            $customer_location = CustomerLocation::with('customer')->find($booking->pivot->customer_location_id);

            $more_data[] = [
                'amount' => $compartment->amount,
                'compartment_name' => $compartment->name,
                'customer_location' => $customer_location->only('id', 'latitude', 'longitude', 'province', 'district', 'commune', 'village', 'home_number'),
                'customer' => [
                    'id' => $customer_location->customer->id,
                    'name' => $customer_location->customer->name,
                    'phone_number' => $customer_location->customer->getMeta('mobno'),
                    'customer_image' => $customer_location->customer->getMeta('customer_image') ? url('uploads/' . $customer_location->customer->getMeta('customer_image')) : null,
                ],
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image ? url('uploads/'. $product->image) : null
                ]
            ];

            $total += $compartment->amount;
        }


        return $this->only('id', 'status') + [
            'direction' => $this->direction->name,
            'delivery_date' => DateLib::getMobileDateTimeString($this->delivery_date),
            'expected_date' => DateLib::getMobileDateTimeString($this->expected_date),
            'created_at' => DateLib::getMobileDateTimeString($this->created_at),
            'more_data' => $more_data,
            'total' => $total
        ];
    }
}
