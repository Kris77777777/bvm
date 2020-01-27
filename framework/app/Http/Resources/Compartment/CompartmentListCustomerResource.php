<?php

namespace App\Http\Resources\Compartment;

use Illuminate\Http\Resources\Json\JsonResource;

class CompartmentListCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'name', 'amount');
    }
}
