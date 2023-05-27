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
        $title = app()->getLocale() == 'km' ? ($this->notification->title_kh ? $this->notification->title_kh : $this->notification->title_en) : ($this->notification->title_en ? $this->notification->title_en : $this->notification->title_kh);
        $content = app()->getLocale() == 'km' ? ($this->notification->content_kh ? $this->notification->content_kh : $this->notification->content_en) : ($this->notification->content_en ? $this->notification->content_en : $this->notification->content_kh);
        return [
            'id' => $this->not_id,
            'read' => !!$this->read,
            'title' => $title,
            'content' => $content,
            'type' => $this->notification->type,
            'status' => $this->notification->delivery ? $this->notification->delivery->status : '',
            'type_id' => $this->notification->type_id,
            'created_at' => DateLib::convertDatetoString($this->created_at, 'M D Y h:i:s')
        ];
    }
}
