<?php

namespace App\Model;

use App\Http\Traits\Api\FeedbackTrait;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use FeedbackTrait;

    protected $fillable = [
        'user_id', 'user_type', 'from_id', 'from_type', 'feedback'
    ];

    public function user()
    {
        return $this->morphTo('user');
    }

    public function from()
    {
        return $this->morphTo('from');
    }
}
