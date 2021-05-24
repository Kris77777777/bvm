<?php

namespace App\Http\Resources\Order;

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
        return $this->only(
            'id'
        ) + [
            'start_date' => $this->start_date ? DateLib::convertDatetoString($this->start_date) : '',
            'arrived_date' => $this->arrive_date ? DateLib::convertDatetoString($this->arrive_date) : '',
            'customer' => $this->location->customer->name ?? '',
            'distance' => $this->location->distance ?? '',
            'station' => $this->location->name ?? '',
            'address' => $this->location->address ?? '',
            'province' => $this->location->province->name ?? '',
            'product' => $this->product->name ?? '',
            'amount' => $this->amount ?? '',
            'product_image' => url($this->product->image) ?? ''
        ];
    }
}
