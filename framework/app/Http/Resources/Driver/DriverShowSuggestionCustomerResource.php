<?php

namespace App\Http\Resources\Driver;

use App\Http\Resources\Compartment\CompartmentListDriverResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverShowSuggestionCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $available_compartments = $this->driver_vehicle
                                        ->vehicle->compartments;
                                        // ->compartments()
                                        // ->where(function ($query) {
                                        //     $query->where('is_booked', 0)
                                        //         ->orWhereNull('is_booked');
                                        // });

        return [
            'driver_id' => $this->id,
            'license_plate' => $this->driver_vehicle->vehicle->license_plate ?? '',
            'total' => $this->driver_vehicle->vehicle->compartments->sum('amount'),
            'available' => $available_compartments->sum('amount'),
            'available_compartments' => CompartmentListDriverResource::collection($available_compartments->get())
        ];
    }
}
