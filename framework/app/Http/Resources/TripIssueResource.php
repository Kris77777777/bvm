<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripIssueResource extends JsonResource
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
                'name' => app()->getLocale() == 'km' ? $this->name_kh : $this->name,
                'icon' => url('uploads/'. $this->icon)
            ];
    }
}
