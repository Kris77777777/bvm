<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'id', 
        'type', 
        'type_id', 
        'title_en', 
        'title_kh',
        'content_en',
        'content_kh',
        'data'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function notification_users()
    {
        return $this->hasMany(NotificationUser::class, 'not_id');
    }

    public function notification_user()
    {
        return $this->hasOne(NotificationUser::class, 'not_id');
    }
    
    function delivery()
    {
        return $this->belongsTo(Delivery::class, 'type_id');
    }
}