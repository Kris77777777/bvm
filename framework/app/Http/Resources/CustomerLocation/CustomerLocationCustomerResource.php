<?php

namespace App\Http\Resources\CustomerLocation;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerLocationCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id') + [
            'province' => app()->getLocale() == 'km' ? $this->province->name_kh : $this->province->name,
            'address' => app()->getLocale() == 'km' ? $this->village->name . ' ' . $this->commune->name . ' ' . $this->district->name .' '.$this->province->name_kh : $this->village->name . ' ' . $this->commune->name . ' ' . $this->district->name .' '.$this->province->name,
        ];
    }
}
