<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MainRoute extends Model
{
    protected $fillable = [
        'name'
    ];

    public $timestamps = false;

    public function routes()
    {
        return $this->hasMany(Direction::class, 'main_route_id');
    }
}
