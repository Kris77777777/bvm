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
        return $query->where('driver_id', auth()->user()->id);
    }

    public static function listCustomer($params)
    {
        $data = self::with('products')
            ->ownerCustomer()
            ->when($params['status'] == 'confirmed', function ($q) {
                $q->whereHas('orders.delivery', function ($q) {
                    $q->whereNotIn('status', ['preparation']);
                });
            })
            ->whenWhere('status', $params['status'])
            ->when(filled($params['search']), function ($query) use ($params) {
                $query->where(function ($query) use ($params) {
                    $query->where('id', 'LIKE', '%' . filter_var($params['search'], FILTER_SANITIZE_NUMBER_INT) . '%');
                });
            })
            ->when($params['query'] == 'week' ,function ($q){
                $q->whereBetween('created_at' , [now()->subDay(6),now()]);
            })
            ->when($params['query'] == 'month' ,function ($q){
                $q->whereBetween('created_at' , [now()->subDay(29),now()]);
            })
            ->when(filled($params['from'] && $params['to']) ,function ($q) use ($params){
                $q->whereBetween('created_at' , [$params['from'], $params['to']]);
            });

        return ListingHelper::getListBySortLimit($data, $params);
    }

    public static function customerCancel($id,$params)
    {
        $booking = self::ownerCustomer()
            ->when($params['query'] == 'week' ,function ($q){
                $q->whereBetween('created_at' , [now()->subDay(6),now()]);
            })
            ->when($params['query'] == 'month' ,function ($q){
                $q->whereBetween('created_at' , [now()->subDay(29),now()]);
            })
            ->when(filled($params['from'] && $params['to']) ,function ($q) use ($params){
                $q->whereBetween('created_at' , [$params['from'], $params['to']]);
            })
            ->find($id);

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