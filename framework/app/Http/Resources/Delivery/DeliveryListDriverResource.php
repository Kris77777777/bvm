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
            'warehouse_export_card' => !empty($this->warehouse_export_card),
            'customs_card' => !empty($this->customs_card),
            'second_driver' => $this->secondDriver->name ?? null,
            'distance' => $this->fuel->trip_distance ?? null,
            'fuel_commision' => $this->fuel->fuel_for_mission + $this->fuel->request_extra_fuel_mission,
            'money_commision' => ($this->fuel->extra_mission_allowance + $this->fuel->default_mission_allowance) ?? null, 
            // 'product_amount' => $this->compartments->sum('amount'),
            'direction' => $this->direction->name,
        ];
    }
}
