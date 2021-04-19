<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Direction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 
        'region',
        'main_route_id',
        'description'
    ];

    /** ================ Relationships ==================== */
    public function main_route()
    {
        return $this->belongsTo(MainRoute::class, 'main_route_id');
    }
}
