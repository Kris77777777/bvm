<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
use App\Model\Delivery;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Order\OrderShowResource;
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
        $is_visible = false;
        $orders = OrderListResource::collection($this->orders);
        $provinces = collect(json_decode(json_encode($orders)))->pluck('province');
        $distance = collect(json_decode(json_encode($orders)))->sum('distance');
        $first_delivery = Delivery::where('status', '=', config('delivery.status.confirmed'))
                ->ownerDriver()->first();
        if($first_delivery && $first_delivery->id == $this->id && $first_delivery->status == config('delivery.status.confirmed')) {
            $is_visible = true;
        }

        if($first_delivery && $first_delivery->id == $this->id && $first_delivery->status == config('delivery.status.start_delivery')) {
            $is_visible = true;
        }

        $total_mission_allowance = $this->mission_allowance + $this->additional_mission_allowance;
        if (auth()->user()->id == $this->second_driver->id) {
            $total_mission_allowance = $this->second_driver_mission_allowance;
        }
        $total_fuel_for_mission = $this->fuel_for_mission + $this->additional_fuel_for_mission;

        return $this->only(
            'id', 
            'status'
            ) + [
            'fuel_for_mission' => numeric_format($this->fuel_for_mission) ?? 0,
            'mission_allowance' => currency_format($total_mission_allowance) ?? 0,
            'has_delivery_note' => $this->delivery_note ? true : false,
            'has_custom_delivery_note' => $this->custom_delivery_note ? true : false,
            'main_driver_name' => $this->driver->name ?? '',
            'second_driver_name' => $this->second_driver->name ?? '',
            'distance' => numeric_format($distance) ?? 0,
            'provinces' => $provinces ? $provinces->unique()->toArray() : [],
            'trip_order' => $this->trip_order ?? '',
            'is_visible' => $is_visible
        ];
    }
}
