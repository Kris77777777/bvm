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
            'customs_card' => !empty($this->customs_card),
            'seal_number' => !empty($this->seal_number),
            'second_driver' => $this->secondDriver->name ?? null,
            'distance' => '100', // static
            'fuel_commision' => '15', //Static
            'money_commision' => '100,000', //Static
            // 'product_amount' => $this->compartments->sum('amount'),
            'direction' => $this->direction->name,
        ];
    }
}
