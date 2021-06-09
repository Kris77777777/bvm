<?php

namespace App\Model;

use App\Core\Api\ListingHelper;
use Illuminate\Database\Eloquent\Model;

class NotificationUser extends Model
{
    protected $fillable = [
        'id', 'user_id', 'user_type', 'not_id', 'read'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'read' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    function notification()
    {
        return $this->belongsTo(Notification::class, 'not_id');
    }
    
    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopeOwnerDriver($query)
    {
        return $query->where('user_id', auth()->user()->id)
                    ->where('user_type', Driver::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Static functions
    |--------------------------------------------------------------------------
    */

    public static function listForDriver($params)
    {
        $list = self::query()->with('notification')
                ->ownerDriver();

        return listLimit($list, $params);
    }

    public static function read($type, $id)
    {
        NotificationUser::where('user_id', auth()->user()->id)
                    ->where('user_type', User::class)
                    ->where(function ($q) {
                        $q->where('read', 0)
                            ->orWhereNull('read');
                    })
                    ->whereHas('notification', function ($q) use ($type, $id) {
                        $q->where('type', $type)
                            ->where('type_id', $id);
                    })
                    ->update(['read' => 1]);
    }
}