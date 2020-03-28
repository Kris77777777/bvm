<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;

trait PrePareDeliveryTrait
{
    public function scopeOwnerDriver($query)
    {
        return $query->whereHas('vehicle', function ($q) {
            $q->whereHas('driver', function ($q) {
                $q->where('driver_id', auth()->user()->id);
            });
        });
    }

    public static function listDriver($params)
    {
        switch ($params['status']) {
            case 'pending':
                $status = ['preparation'];
                break;
            case 'delivery':
                $status = ['confirmed', 'start_delivery'];
                break;
            case 'coming_up':
                $status = ['preparation'];
                break;
            case 'completed':
                $status = ['completed'];
                break;
            default:
                $status = null;
                break;
        }

        $list = self::with('direction')
                    ->ownerDriver()
                    ->whereIn('status', $status)
                    ->when(filled($params['search']), function ($q) use($params) {
                        $q->whereHas('direction', function ($q) use($params) {
                            $q->where('name', 'LIKE', '%' . $params['search'] . '%');
                        });
                    });

        return ListingHelper::getListBySortLimit($list, $params);
    }
}