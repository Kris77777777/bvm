<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryListDriverResource extends JsonResource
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
            'bookings_count' => $this->bookings->count(),
            'second_driver' => $this->secondDriver->name ?? null,
            'product_amount' => $this->compartments->sum('amount'),
            'direction' => $this->direction->name,
            'delivery_date' => DateLib::getMobileDateTimeString($this->delivery_date),
            'expected_date' => DateLib::getMobileDateTimeString($this->expected_date),
            'created_at' => DateLib::getMobileDateTimeString($this->created_at),
        ];
    }
}
