<?php

namespace App\Model;

use App\Http\Traits\Api\FeedbackTrait;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use FeedbackTrait;

    protected $fillable = [
        'customer_id', 'booking_id', 'is_confirmed_off_load', 'status', 'note', 'read'
    ];
}
