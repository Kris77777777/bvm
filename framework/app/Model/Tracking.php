<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    protected $fillable = [
        'user_id', 'user_type', 'trackingable_id', 'trackingable_type', 'message', 'note'
    ];

    public function tracking()
    {
        return $this->morphTo('trackingable')->withTrashed();
    }

    public function user()
    {
        return $this->morphTo('user')->withTrashed();
    }

    public function getMessageAttribute($value)
    {
        return __('status.tracking.' . $value) == 'status.tracking.' . $value ? $value : __('status.tracking.' . $value);
    }
}
