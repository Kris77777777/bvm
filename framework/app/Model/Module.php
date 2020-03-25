<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 'category', 'slug'
    ];

    public function actions()
    {
        return $this->belongsToMany(Action::class, 'permissions')->withPivot('id');
    }
}
