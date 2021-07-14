<?php

namespace App\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Kodeine\Metable\Metable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
	use Metable,
		Notifiable,
		SoftDeletes;
	protected $dates = ['deleted_at'];
	protected $table = "users";
	protected $metaTable = 'users_meta'; //optional.
	protected $fillable = [
		'name', 
		'email', 
		'password', 
		'user_type', 
		'group_id', 
		'api_token', 
		'created_by',
		'updated_by',
		'approved_by',
		'status'
	];

	protected $hidden = ['password', 'remember_token', 'api_token'];

	protected function getMetaKeyName() {
		return 'user_id'; // The parent foreign key
	}

	/*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
	}

	/*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
	
    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
    }
	
	// public function get_detail() {
	// 	return $this->hasOne("App\Model\UserMeta")->withTrashed();
	// }

	public function user_data() {
		return $this->hasMany("App\Model\UserData", 'user_id', 'id')->withTrashed();
	}

	public function vehicle_detail() {
		return $this->hasMany('App\Model\VehicleModel', 'user_id', 'id')->withTrashed();
	}

	public function driver_vehicle() {
		return $this->hasOne("App\Model\DriverVehicleModel", "driver_id", "id");
	}
	public function permissions(){
	    return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    public function notification_users()
    {
        return $this->morphMany(NotificationUser::class, 'user');
    }

    public function unread_notification_users()
    {
        return $this->morphMany(NotificationUser::class, 'user')->orderBy('created_at', 'desc')->where(function ($q) {$q->where('read', 0)->orWhereNull('read'); });
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
	}

	public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public static function listWhereHasPermission($module_slug, $action_slug, $user_ids = 'all')
    {
        return  self::whereHas('roles.permissions', function($q) use ($module_slug, $action_slug) {
            $q->whereHas('module', function($q) use ($module_slug) {
				$q->where('slug', $module_slug);
			})
			->whereHas('action', function($q) use ($action_slug) {
				$q->where('slug', $action_slug);
			});
		})
		// ->when($user_ids != 'all', function($q) use ($user_ids) {
		// 	$q->whereIn('id', is_array($user_ids) ? $user_ids : [$user_ids]);
		// })
		->get();
	}

    public static function getIdsWhereHasPermission($module_slug, $action_slug, $user_ids = null)
    {
        return self::listWhereHasPermission($module_slug, $action_slug, $user_ids)->pluck('id');
	}
}