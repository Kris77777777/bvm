<?php

namespace App\Http\Resources\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerVehicleSuggestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'driver_id' => $this->id,
            'license_plate' => $this->driver_vehicle->vehicle->license_plate ?? '',
            'total' => $this->driver_vehicle->vehicle->compartments->sum('amount'),
            'available' => $this->driver_vehicle->vehicle->compartments()->where('is_booked', 0)->orWhereNull('is_booked')->sum('amount')
        ];
    }
}
