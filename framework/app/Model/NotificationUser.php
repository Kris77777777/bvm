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

    function notification()
    {
        return $this->belongsTo(Notification::class, 'not_id');
    }

    public function scopeOwner($query, $user_class)
    {
        return $query->where('user_id', auth()->user()->id)->where('user_type', $user_class);
    }

    public static function listCustomer($params)
    {
        $list = self::with('notification')->owner(Customer::class);

        return ListingHelper::getListBySortLimit($list, $params);
    }

    public static function listDriver($params)
    {
        $list = self::with('notification')->owner(Driver::class);

        return ListingHelper::getListBySortLimit($list, $params);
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