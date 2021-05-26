<?php

namespace App\Http\Resources\TripIssue;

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
                'name' => $this->name ?? '',
                'icon' => $this->icon ? url($this->icon) : ''
            ];
    }
}
