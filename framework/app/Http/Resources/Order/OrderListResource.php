<?php

namespace App\Http\Resources\Order;

use App\Model\Order;
use App\Core\DateLib;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $orders = Order::where('customer_location_id', $this->customer_location_id)
                    ->where('delivery_id', $this->delivery_id)
                    ->get();

        return $this->only(
            'id'
        ) + [
            'start_date' => $this->start_date ? DateLib::convertDatetoString($this->start_date) : '',
            'arrived_date' => $this->arrive_date ? DateLib::convertDatetoString($this->arrive_date) : '',
            'customer' => $this->location->customer->name ?? '',
            'distance' => $this->location->distance ?? '',
            'station' => $this->location->name ?? '',
            'station_id' => $this->customer_location_id ?? '',
            'address' => $this->location->address ?? '',
            'province' => $this->location->province->name ?? '',
            'latitude' => $this->location->latitude ?? '',
            'longitude' => $this->location->longitude ?? '',
            'products' => OrderProductListResource::collection($orders)
        ];
    }
}
