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
        return $this->only('id', 'province') + [
            'address' => $this->village . ' ' . $this->commune . ' ' . $this->district . ' ' . $this->province
        ];
    }
}
