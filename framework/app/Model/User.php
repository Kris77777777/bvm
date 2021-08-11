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
	// protected $metaTable = 'users_meta'; //optional.
	protected $fillable = [
		'name', 
		'email', 
		'password', 
		'user_type', 
		'manager_id', 
		'api_token', 
		'created_by',
		'updated_by',
		'approved_by',
		'status',
		'image'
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
    | Accessor & Mutator
    |--------------------------------------------------------------------------
	*/
	
	public function getRoleIdsAttribute()
	{
		return $this->user_roles()->pluck('role_id');
	}

	public function setPasswordAttribute($value)
    {
        if(filled($value))
            return $this->attributes['password'] = bcrypt($value);
	}
	
	public function getFirstNameAttribute()
	{
		return explode(' ', $this->name)[0];
	}

	public function getLastNameAttribute()
	{
		return explode(' ', $this->name)[1];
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

	public function user_roles()
	{
		return $this->hasMany(UserRole::class, 'user_id', 'id');
	}

	public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
	}

	public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id', 'id');
	}
	
	public function images()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'image');
    }

    public function documents()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'file');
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