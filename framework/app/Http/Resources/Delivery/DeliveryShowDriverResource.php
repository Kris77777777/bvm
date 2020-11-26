<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
use App\Model\Compartment;
use App\Model\CustomerLocation;
use App\Model\Product;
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
            'delivery_date' => DateLib::getMobileDateTimeString($this->delivery_date),
            'expected_date' => DateLib::getMobileDateTimeString($this->expected_date),
            'created_at' => DateLib::getMobileDateTimeString($this->created_at),
            'order_total' => $this->orders_count,
            'orders' => OrderListDriverResource::collection($this->orders)
           
        ];
    }
}
