<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Issue extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 
        'user_type', 
        'from_id', 
        'from_type', 
        'trip_issue_id', 
        'note'
    ];

    public function from()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->morphTo('user');
    }

    public function driver()
    {
        return $this->hasOne(Driver::class, 'id', 'user_id');
    }

    public function trip_issue()
    {
        return $this->belongsTo(TripIssue::class);
    }
}
