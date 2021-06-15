<?php

namespace App\Http\Resources\Order;

use App\Core\DateLib;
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
        return $this->only(
            'id'
        ) + [
            'name' => $this->product->name ?? '',
            'amount' => numeric_format($this->amount) ?? '',
            'image' => $this->product ? url($this->product->image) : ''
        ];
    }
}
