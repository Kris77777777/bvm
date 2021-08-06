<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $fillable = [
        'user_id',
        'role_id'
    ];

    public $timestamps = false;

    public static function store($role_ids, $user_id = null) {
        self::where('user_id', $user_id)->delete();
        foreach($role_ids as $role_id) {
            self::create([
                'user_id' => $user_id,
                'role_id' => $role_id
            ]);
        }
    }
}
