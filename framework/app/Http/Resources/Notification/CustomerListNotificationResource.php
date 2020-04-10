<?php

namespace App\Http\Resources\Notification;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerListNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->not_id,
            'read' => !!$this->read,
            'title_en' => $this->notification->title_en,
            'title_kh' => $this->notification->title_kh,
            'content_en' => $this->notification->content_en,
            'content_kh' => $this->notification->content_kh,
            'type' => $this->notification->type,
            'type_id' => $this->notification->type_id,
            'created_at' => $this->notification->created_at->timestamp
        ];
    }
}
