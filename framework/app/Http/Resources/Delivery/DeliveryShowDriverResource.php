<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
use App\Http\Resources\Order\OrderListResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Order\OrderListDriverResource;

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
            'direction' => $this->direction->name,
            'order_total' => $this->orders_count,
            'orders' => OrderListResource::collection($this->orders)
        ];
    }
}
