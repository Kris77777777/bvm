<?php

namespace App\Http\Resources\Discharge;

use Illuminate\Http\Resources\Json\JsonResource;

class DischargeListCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id','type')
            +['description' => app()->getLocale() == 'km' ? $this->description_kh : $this->description,
                'image' => url('uploads/'. $this->image),
            ];
    }
}
