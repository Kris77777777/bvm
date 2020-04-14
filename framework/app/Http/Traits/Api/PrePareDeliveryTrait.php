<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Core\NotificationLib;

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
                $status = ['confirmed'];
                break;
            case 'delivery':
                $status = ['approved', 'start_delivery'];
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

    public static function startDriver($id)
    {
        $prepare_delivery = self::with('bookings.customer', 'direction')->ownerDriver()->where('status', 'approved')->find($id);

        if(!$prepare_delivery) {
            return false;
        }

        $prepare_delivery->update(['status' => 'start_delivery']);

        $customer_ids = $prepare_delivery->bookings()->distinct('customer_id')->pluck('customer_id');

        NotificationLib::createAndSend('customer', $customer_ids, [
            'type' => 'booking',
            'message' => [
                'en' => 'Your booking has start delivery has direction ' . $prepare_delivery->direction->name . ' will stop at your station.',
                'kh' => 'ការកក់របស់អ្នកបានចាប់ផ្តើមការដឹកជញ្ជូនមានទិសដៅ ' . $prepare_delivery->direction->name . ' នឹងឈប់នៅស្ថានីយ៍របស់អ្នក។'
            ],
            'title' => [
                'en' => 'Your booking has start delivery',
                'kh' => 'ការកក់របស់អ្នកបានចាប់ផ្តើម'
            ]
        ], 'booking');

        return true;
    }
}