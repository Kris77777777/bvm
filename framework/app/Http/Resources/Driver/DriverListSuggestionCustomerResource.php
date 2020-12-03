<?php

namespace App\Http\Resources\Driver;

use Illuminate\Http\Resources\Json\JsonResource;

class DriverListSuggestionCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $compartments = $this->driver_vehicle->vehicle->compartments();

        $available_compartments = $this->driver_vehicle->vehicle->compartments;
                                    // ->compartments()
                                    // ->where(function ($query) {
                                    //     $query->where('is_booked', 0)
                                    //         ->orWhereNull('is_booked');
                                    // });
        return [
            'driver_id' => $this->id,
            'license_plate' => $this->driver_vehicle->vehicle->license_plate ?? '',
            'total' => $compartments->sum('amount'),
            'available' => $available_compartments->sum('amount')
        ];
    }
}
