<?php

namespace App\Http\Resources\Delivery;

use App\Core\DateLib;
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
        $orders = OrderListResource::collection($this->orders);
        $provinces = collect(json_decode(json_encode($orders)))->pluck('province');
        $distance = collect(json_decode(json_encode($orders)))->sum('distance');
        return $this->only(
            'id', 
            'status',
            'fuel_for_mission'
            ) + [
            'mission_allowance' => currency_format($this->mission_allowance) ?? 0,
            'has_delivery_note' => $this->delivery_note ? true : false,
            'has_custom_delivery_note' => $this->custom_delivery_note ? true : false,
            'second_driver_name' => $this->second_driver->name ?? '',
            'distance' => $distance ?? 0,
            'provinces' => $provinces->unique('province') ?? [],
            'is_visible' => ($this->status <> config('delivery.status.confirmed')) ? false : true
        ];
    }
}
