<?php

namespace App\Http\Resources\Prodcut;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'name', 'description') + [
            'image' => url('uploads/'. $this->image)
        ];
    }
}
