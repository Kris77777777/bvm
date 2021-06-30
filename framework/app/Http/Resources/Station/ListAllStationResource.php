<?php

namespace App\Http\Resources\Station;

use Illuminate\Http\Resources\Json\JsonResource;

class ListAllStationResource extends JsonResource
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
            'id' => $this->id,
            'customer_id' => $this->customer_id ?? '',
            'main_direction_id' => $this->main_route->id ?? '',
            'location_code' => $this->location_code ?? '',
            'name' => $this->name ?? '',
            'location_direction' => $this->location_code.'-'.$this->name ?? ''
            // 'location_direction' => $this->location_code.($this->main_route ? '-'. $this->main_route['name'] : '')
        ];
    }
}
