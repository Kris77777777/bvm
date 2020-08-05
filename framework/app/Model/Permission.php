<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'id', 'module_id', 'action_id'
    ];

    public function module()
    {
        return $this->belongsTo(Module::class)->where('enable_status', 1);
    }

    public function action()
    {
        return $this->belongsTo(Action::class)->where('enable_status', 1);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
