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

        $first_progress_station = Order::where('status', '<>', 'completed')
                                ->where('delivery_id', $this->delivery_id)
                                ->first();

        return $this->only(
            'id'
        ) + [
            'status' => $this->status ?? '',
            'start_date' => $this->start_date ? DateLib::convertDatetoString($this->start_date) : '',
            'arrived_date' => $this->arrive_date ? DateLib::convertDatetoString($this->arrive_date) : '',
            'customer' => $this->location->customer->name ?? '',
            'distance' => numeric_format($this->location->distance) ?? 0,
            'station' => $this->location->name ?? '',
            'station_id' => $this->customer_location_id ?? '',
            'address' => $this->location->address ?? '',
            'province' => $this->location->province->name_kh ?? '',
            'latitude' => $this->location->latitude ?? '',
            'longitude' => $this->location->longitude ?? '',
            'products' => OrderProductListResource::collection($orders),
            'is_enable' => ($first_progress_station && $first_progress_station->customer_location_id == $this->customer_location_id) ? true : false
        ];
    }
}
