<?php

namespace App\Model;

use App\Http\Traits\BuilderWhenHelperTrait;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use BuilderWhenHelperTrait;

    protected $fillable = [
        'id', 
        'name', 
        'description', 
        'status',
        'approved_by',
        'created_by',
        'updated_by'
    ];

    protected $hidden = [
        'pivot'
    ];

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

    // public function scopeWhenSearch($query, $search)
    // {
    //     $query->when(filled($search), function ($query) use ($search) {
    //         $query->where('name', 'LIKE', '%' . $search . '%');
    //     });
    // }
    
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles')->withPivot(['user_id','role_id']);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public static function listAdmin($params)
    {
        return self::whenSearch($params['search'])
            ->whenWhere('enable_status', $params['enable_status'])
            ->where('id', '<>', 1)
            ->sortLimitTotal($params);
    }

    public static function listAll()
    {
        return self::active()->get(['id', 'name']);
    }

    public static function createAdmin($request)
    {
        $role = self::create($request->only('name', 'description', 'enable_status'));

        $role->permissions()->sync($request->permissions);
    }

    public static function updateAdmin($request, $id)
    {
        $role = self::find($id);

        if(!$role) return false;

        $role->permissions()->sync($request->permissions);

        return $role->update($request->only('name', 'description', 'enable_status'));
    }
}
