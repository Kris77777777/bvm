<?php

namespace App\Model;

use App\Http\Traits\Api\IssueTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Issue extends Model
{
    use IssueTrait,
        SoftDeletes;

    protected $fillable = [
        'user_id', 'user_type', 'from_id', 'from_type', 'trip_issue_id', 'note'
    ];

    public function from()
    {
        return $this->morphTo();
    }

    public function creator()
    {
        return $this->morphTo('user');
    }

    public function trip_issue()
    {
        return $this->belongsTo(TripIssue::class);
    }
}
