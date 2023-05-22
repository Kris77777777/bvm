<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Core\NotificationLib;
use App\Model\Order;

trait DeliveryTrait
{
    public function scopeOwnerDriver($query)
    {
        return $query->whereHas('vehicle', function ($q) {
            $q->whereHas('driver', function ($q) {
                $q->where('driver_id', auth()->user()->id)
                ->orWhere('second_driver_id', auth()->user()->id);;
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
                $status = [];
                break;
        }

        $list = self::with('direction')
                    ->ownerDriver()
                    ->when($status ,function ($q) use($status){
                        $q->whereIn('status', $status);
                    })
                    ->when(filled($params['search']), function ($q) use($params) {
                        $q->whereHas('direction', function ($q) use($params) {
                            $q->where('name', 'LIKE', '%' . $params['search'] . '%');
                        });
                    })
            ->when(filled($params['from_date']), function($q) use ($params) {
                $q->whereDate('created_at', '>=', $params['from_date']);
            })
            ->when(filled($params['to_date']), function($q) use ($params) {
                $q->whereDate('created_at', '<=', $params['to_date']);
            });


        return ListingHelper::getListBySortLimit($list, $params);
    }

    public static function startDriver($id)
    {
        $delivery = self::with('bookings.customer', 'direction' ,'bookings')->ownerDriver()->where('status', 'confirmed')->find($id);

        if(!$delivery) {
            return false;
        }

        $delivery->update(['status' => 'start_delivery']);

        $customer_ids = $delivery->bookings()->distinct('customer_id')->pluck('customer_id');

       $delivery->orders()->update(['status' => 'in_progress','start_date'=>now()]);
      
        NotificationLib::createAndSend('customer', $customer_ids, [
            'type' => 'booking',
            'message' => [
                'en' => 'Your booking has start delivery has direction ' . $delivery->direction->name . ' will stop at your station.',
                'kh' => 'ការកក់របស់អ្នកបានចាប់ផ្តើមការដឹកជញ្ជូនមានទិសដៅ ' . $delivery->direction->name . ' នឹងឈប់នៅស្ថានីយ៍របស់អ្នក។'
            ],
            'title' => [
                'en' => 'Your booking has start delivery',
                'kh' => 'ការកក់របស់អ្នកបានចាប់ផ្តើម'
            ]
        ], 'booking');

        return true;
    }
}