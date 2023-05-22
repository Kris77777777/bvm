<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Model\Order;
use App\Model\Compartment;
use App\Model\CustomerLocation;
use App\Model\Driver;

trait BookingTrait
{
    public function scopeOwnerCustomer($query)
    {
        return $query->where('customer_id', auth()->user()->id);
    }

    public function scopeOwnerDriver($query)
    {
        return $query->where('driver_id', auth()->user()->id)
                    ->orWhere('second_driver_id', auth()->user()->id);
    }

    public static function listCustomer($params)
    {
        $data = self::with('products')
            ->ownerCustomer()
            ->when(filled($params['status']), function ($query) use ($params) {

                $query->when($params['status'] == 'canceled' || $params['status'] == 'customer_canceled' ,function ($q)
                {
                    $q->where('status' , 'canceled')->orWhere('status' ,'customer_canceled');
                });

                $query->when($params['status'] == 'confirmed' ,function ($q)
                {
                    $q->whereHas('orders.delivery', function ($q) {
                        $q->whereNotIn('status', ['preparation']);
                    });
                });

                $query->when($params['status'] != 'confirmed' && $params['status'] != 'canceled' && $params['status'] != 'customer_canceled',function ($q) use ($params)
                {
                    $q->whenWhere('status', $params['status']);
                });


            })
//            ->when($params['status'] == 'confirmed', function ($q) {
//                $q->whereHas('orders.delivery', function ($q) {
//                    $q->whereNotIn('status', ['preparation']);
//                });
//            })
//            ->when($params['status'] == 'canceled' ,function ($q)
//            {
//                $q->where('status' , 'canceled')->orWhere('status' ,'customer_canceled');
//            })
//            ->when('status', $params['status'])
            ->when(filled($params['search']), function ($query) use ($params) {
                $query->where(function ($query) use ($params) {
                    $query->where('id', 'LIKE', '%' . filter_var($params['search'], FILTER_SANITIZE_NUMBER_INT) . '%');
                });
            })
            ->when(filled($params['from_date']), function($q) use ($params) {
                    $q->whereDate('created_at', '>=', $params['from_date']);
            })
            ->when(filled($params['to_date']), function($q) use ($params) {
                        $q->whereDate('created_at', '<=', $params['to_date']);
            });

        return ListingHelper::getListBySortLimit($data, $params);
    }

    public static function customerCancel($id)
    {
        $booking = self::ownerCustomer()->find($id);

        if(!$booking) {
            return [
                'error_message' => 'Booking not found'
            ];
        } else if($booking->status != 'pending') {
            return [
                'error_message' => 'Can not cancel booking, booking already confirmed'
            ];
        }

        return $booking->update([
            'status' => 'customer_canceled'
        ]);
    }
}