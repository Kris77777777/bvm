<?php

namespace App\Http\Resources\Driver;

use App\Http\Resources\Compartment\CompartmentListCustomerResource;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverListSuggestionByBookingAdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $available_compartments = $this->driver_vehicle->vehicle->compartments()
                                        ->where(function ($query) use ($request) {
                                            $query
                                                // ->where('is_booked', 0)
                                                // ->orWhereNull('is_booked')
                                                ->orwhereHas('bookings', function ($query) use ($request) {
                                                    $query->where('bookings.id', $request->booking_id)
                                                        ->whereIn('bookings.status', ['pending']);
                                                });
                                        });

        return [
            'driver_id' => $this->id,
            'license_plate' => $this->driver_vehicle->vehicle->license_plate ?? '',
            'total' => $this->driver_vehicle->vehicle->compartments->sum('amount'),
            'available' => $available_compartments->sum('amount'),
            'available_compartments' => CompartmentListCustomerResource::collection($available_compartments->get())
        ];
    }
}
