<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        return $this->only(
            'id'
        ) + [
            'name' => $this->product->name ?? '',
            'amount' => $this->amount ?? '',
            'image' => $this->product->image ? url($this->product->image) : ''
        ];
    }
}
