<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Model\BookingCompartment;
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

    public static function customerBookingTruck($request)
    {
        $customer_location= CustomerLocation::with('directions')->find($request->customer_location_id);

        if(!$customer_location) {
            return false;
        }

        $driver = Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->directions->pluck('id'));

        foreach ($request->booking as $data) {
            $driver->whereHas('driver_vehicle.vehicle.compartments', function ($query) use ($data) {
                $query->where(function ($query) {
                    $query->where('compartments.is_booked', 0)
                    ->orWhereNull('compartments.is_booked');
                })
                ->where('compartments.id', $data['compartment_id']);
            });
        }

        $driver = $driver->find($request->driver_id);

        if(!$driver) {
            return false;
        }

        $booking = self::create($request->only('driver_id', 'customer_location_id', 'note') + [
            'status' => 'booked',
            'customer_id' => auth()->user()->id,
            'expected_at' => $request->expected_date . ' ' . $request->expected_time
        ]);

        foreach ($request->booking as $data) {
            Compartment::where('id', $data['compartment_id'])->update(['is_booked' => 1]);

            BookingCompartment::create([
                'booking_id' => $booking->id,
                'compartment_id' => $data['compartment_id'],
                'product_id' => $data['product_id']
            ]);
        }

        return $booking;
    }

    public static function customerBookingQuick($request)
    {
        $booking = self::create([
            'customer_id' => auth()->user()->id,
            'customer_location_id' => $request->customer_location_id,
            'status' => 'booked',
            'expected_at' => $request->expected_date . ' ' . $request->expected_time,
            'is_quick_booking' => 1,
            'note' => $request->note
        ]);

        $booking->quick_booking_products()->sync($request->booking);

        return $booking;
    }

    public static function listCustomer($params)
    {
        $data = self::ownerCustomer()
            ->when(filled($params['search']), function ($query) use ($params) {
                $query->where(function ($query) use ($params) {
                    $query->where('status', 'LIKE', '%' . $params['search'] . '%')
                        ->orWhere('id', 'LIKE', '%' . filter_var($params['search'], FILTER_SANITIZE_NUMBER_INT) . '%');
                });
            });

        return ListingHelper::getListBySortLimit($data, $params);
    }

    public static function listDriver($params)
    {
        $data = self::ownerDriver()
                    ->when(filled($params['search']), function ($query) use ($params) {
                        $query->where(function ($query) use ($params) {
                            $query->where('status', 'LIKE', '%' . $params['search'] . '%')
                                ->orWhere('id', 'LIKE', '%' . filter_var($params['search'], FILTER_SANITIZE_NUMBER_INT) . '%');
                        });
                    });

        return ListingHelper::getListBySortLimit($data, $params);
    }
}