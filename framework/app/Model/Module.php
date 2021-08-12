<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 'category', 'slug', 'enable_status'
    ];

    public function actions()
    {
        return $this->belongsToMany(Action::class, 'permissions')->withPivot('id');
    }

    public function permission()
    {
        return $this->belongsTo(Action::class, 'module_id');
    }
}
