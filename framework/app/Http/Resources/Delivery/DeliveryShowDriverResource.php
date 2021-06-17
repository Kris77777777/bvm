<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
use App\Http\Resources\Order\OrderListResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryShowDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'status') + [
            'direction' => $this->main_direction->name ?? '',
            'order_total' => $this->orders_count ?? 0,
            'first_station_id' => $this->orders()->first()->customer_location_id ?? '',
            'orders' => OrderListResource::collection($this->orders->sortBy(function($order) {
                return $order->location->distance;
            }), 'asc'),
        ];
    }
}
