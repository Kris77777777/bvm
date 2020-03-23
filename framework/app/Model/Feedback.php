<?php

namespace App\Model;

use App\Http\Traits\Api\FeedbackTrait;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use FeedbackTrait;

    protected $fillable = [
        'user_id', 'user_type', 'booking_id', 'prepare_delivery_id', 'is_confirmed_off_load', 'status', 'note', 'read'
    ];

    public function user()
    {
        return $this->morphTo();
    }
}
