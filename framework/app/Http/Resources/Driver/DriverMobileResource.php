<?php

namespace App\Http\Resources\Driver;

use Illuminate\Http\Resources\Json\JsonResource;

class DriverMobileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'name', 'email') + [
            'address' => $this->getMeta('address'),
            'phone_number' => $this->getMeta('mobno'),
            'gender' => !$this->getMeta('gender') ? 'Female' : 'Male',
            'driver_image' => $this->getMeta('driver_image') ? url('uploads/'.$this->getMeta('driver_image')) : null
       ];
    }
}
