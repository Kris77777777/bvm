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

        $first_progress_station_id = Order::where('status', 'in_progress')
                                ->where('delivery_id', $this->delivery_id)
                                ->first()
                                ->customer_location_id;

        return $this->only(
            'id'
        ) + [
            'status' => $this->status ?? '',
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
            'products' => OrderProductListResource::collection($orders),
            'is_enable' => $first_progress_station_id == $this->customer_location_id ? true : false
        ];
    }
}
