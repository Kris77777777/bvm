<?php

namespace App\Http\Resources\Notification;

use App\Core\DateLib;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverListNotificationResource extends JsonResource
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
            'title' => $this->notification->title_kh,
            'content' => $this->notification->content_kh,
            'type' => $this->notification->type,
            'status' => $this->notification->delivery ? $this->notification->delivery->status : '',
            'type_id' => $this->notification->type_id,
            'created_at' => DateLib::convertDatetoString($this->created_at, 'M D Y h:i:s')
        ];
    }
}
