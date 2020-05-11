<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TripIssue extends Model
{
    protected $fillable=['name','icon','noted','name_kh','noted_kh'];
}
