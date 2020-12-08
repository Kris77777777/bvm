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
        return $this->only('id', 'status', 'delivery_date') + [
            'bookings_count' => $this->bookings->count(),
            'warehouse_export_card' => !empty($this->warehouse_export_card),
            'customs_card' => !empty($this->customs_card),
            'second_driver' => $this->secondDriver->name ?? null,
            'distance' => optional($this->fuel)->trip_distance ?? null,
            'fuel_commision' => optional($this->fuel)->fuel_for_mission + optional($this->fuel)->request_extra_fuel_mission,
            'money_commision' => ($this->fuel->extra_mission_allowance + $this->fuel->default_mission_allowance) ?? null, 
            'direction' => $this->direction->name,
        ];
    }
}
