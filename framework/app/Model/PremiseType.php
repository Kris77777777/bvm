<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PremiseType extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];
}
