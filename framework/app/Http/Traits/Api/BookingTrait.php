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
        $customer_location= CustomerLocation::find($request->customer_location_id);

        if(!$customer_location) {
            return [
                'error_message' => 'Customer location not found.'
            ];
        }

        $driver = Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->direction_id);

        $booking_compartment_ids = [];

        foreach ($request->booking as $product_id => $compartment_ids) {
            foreach ($compartment_ids as $compartment_id) {
                $driver->whereHas('driver_vehicle.vehicle.compartments', function ($query) use ($compartment_id) {
                    $query->where('compartments.id', $compartment_id);
                });

                if(in_array($compartment_id, $booking_compartment_ids)) {
                    return [
                        'error_message' => 'One compartment can book only one product.'
                    ];
                }
            }
        }

        $driver = $driver->find($request->driver_id);

        if(!$driver) {
            return [
                'error_message' => 'Vehicle has already booked.'
            ];
        }

        $compartment = $driver->driver_vehicle->vehicle->compartments[0] ?? null;

        if(!$compartment) {
            return [
                'error_message' => 'Vehicle has already booked.'
            ];
        }

        $direction_id = Compartment::getDirectionOfVehicle($compartment);

        if(!($direction_id == null || $customer_location->direction_id == $direction_id))
        {
            return [
                'error_message' => 'Vehicle and your location has wrong direction.'
            ];
        }

        $booking = self::create($request->only('note') + [
                'status' => 'pending',
                'customer_id' => auth()->user()->id,
                'expected_at' => $request->expected_date . ' ' . $request->expected_time
            ]);

        foreach ($request->booking as $product_id => $compartment_ids) {
            foreach ($compartment_ids as $compartment_id) {
                Compartment::where('id', $compartment_id)->update(['is_booked' => 1]);
                $booking_compartment_ids[] = $compartment_id;

                BookingCompartment::create([
                    'booking_id' => $booking->id,
                    'compartment_id' => $compartment_id,
                    'product_id' => $product_id,
                    'customer_location_id' => $request->customer_location_id
                ]);
            }
        }

        return $booking;
    }

    public static function customerBookingQuick($request)
    {
        $booking = self::create([
            'customer_id' => auth()->user()->id,
            'customer_location_id' => $request->customer_location_id,
            'status' => 'pending',
            'expected_at' => $request->expected_date . ' ' . $request->expected_time,
            'is_quick_booking' => 1,
            'note' => $request->note
        ]);

        $booking->quick_booking_products()->sync($request->booking);

        return $booking;
    }

    public static function listCustomer($params)
    {
        switch ($params['status']) {
            case 'delivery':
                $status = ['coming_up', 'arrived'];
                break;
            case 'pending':
                $status = ['pending', 'confirm'];
                break;
            case 'completed':
                $status = ['completed'];
                break;
            default:
                $status = [null];
                break;
        }

        $data = self::with('compartments', 'products', 'quick_booking_products')
            ->ownerCustomer()
            ->whereIn('status', $status)
            ->when(filled($params['search']), function ($query) use ($params) {
                $query->where(function ($query) use ($params) {
                    $query->where('id', 'LIKE', '%' . filter_var($params['search'], FILTER_SANITIZE_NUMBER_INT) . '%');
                });
            });

        return ListingHelper::getListBySortLimit($data, $params);
    }

    public static function listHistoryCustomer($params)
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

    public static function customerCancel($id)
    {
        $booking = self::ownerCustomer()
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