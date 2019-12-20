<?php

namespace App\Http\Resources\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerMobileResource extends JsonResource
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
            'customer_image' => $this->getMeta('customer_image') ? url('uploads/'.$this->getMeta('customer_image')) : null
        ];
    }
}
