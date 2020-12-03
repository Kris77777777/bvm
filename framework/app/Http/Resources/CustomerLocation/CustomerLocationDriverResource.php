<?php

namespace App\Http\Resources\CustomerLocation;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerLocationDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'latitude', 'longitude') + [
                'province' => app()->getLocale() == 'km' ? $this->province->name_kh : $this->province->name,
                'address' => app()->getLocale() == 'km' ? optional($this->village)->name . ' ' . optional($this->commune)->name . ' ' . optional($this->district)->name .' '. optional($this->province)->name_kh : optional($this->village)->name . ' ' . optional($this->commune)->name . ' ' . optional($this->district)->name .' '. optional($this->province)->name,
                ];
    }
}
