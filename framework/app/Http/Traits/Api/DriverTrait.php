<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Core\MediaLib;
use App\Http\Resources\Driver\DriverMobileResource;
use App\Model\DriverLoginAccess;
use Illuminate\Support\Facades\Password;

trait DriverTrait
{
    use BelongToMediaTrait;

    public function scopeWhereDriverCanBookByCustomerLocationDirections($query, $customer_location_direction_ids)
    {
        return $query->with('bookings.customer_location.directions', 'driver_vehicle.vehicle.compartments')
                    ->where(function($query) use ($customer_location_direction_ids) {
                        $query->orWhereDoesntHave('bookings', function ($query) use ($customer_location_direction_ids) {
                            $query->whereIn('status', ['pending']);
                        })
                        ->orwhereHas('bookings', function ($query) use ($customer_location_direction_ids) {
                            $query->whereHas('customer_location.directions', function ($query) use ($customer_location_direction_ids) {
                                    $query->whereIn('directions.id', $customer_location_direction_ids);
                                });
                        });
                    })
                    ->whereHas('driver_vehicle.vehicle.compartments', function ($query) {
                        $query->where('compartments.is_booked', 0)
                            ->orWhereNull('compartments.is_booked');
                    });
    }

    public function scopeWhereDriverCanBookByCustomerLocationDirectionsAndByBooking($query, $customer_location_direction_ids, $booking_id)
    {
        return $query->with('bookings.customer_location.directions', 'driver_vehicle.vehicle.compartments')
            ->where(function($query) use ($customer_location_direction_ids, $booking_id) {
                $query->orWhereDoesntHave('bookings', function ($query) use ($customer_location_direction_ids) {
                    $query->whereIn('status', ['pending']);
                })
                ->orwhereHas('bookings', function ($query) use ($customer_location_direction_ids, $booking_id) {
                    $query->whereHas('customer_location.directions', function ($query) use ($customer_location_direction_ids) {
                        $query->whereIn('directions.id', $customer_location_direction_ids);
                    })
                    ->orWhere('bookings.id', $booking_id);
                });
            })
            ->whereHas('driver_vehicle.vehicle.compartments', function ($query) use ($booking_id) {
                $query->where('compartments.is_booked', 0)
                    ->orWhereNull('compartments.is_booked')
                    ->orwhereHas('bookings', function ($query) use ($booking_id) {
                        $query->orWhere('bookings.id', $booking_id);
                    });
            });
    }

    public static function getLoginAccess($request, $driver)
    {
        $token = Password::getRepository()->createNewToken();
        $authorized = $request->header('Authorize');

        DriverLoginAccess::where('authorized_token', $authorized)->delete();

        $now = DateLib::getNow();

        $auth = DriverLoginAccess::create([
            'driver_id' => $driver->id,
            'authorized_token' => $authorized,
            'access_token' => $token,
            'log_date' => $now->addMonths(3)->toDateTimeString(),
            'status' => true,
            'expired_date' => $now->addMonths(3)->toDateTimeString()
        ]);

        $auth['expired_date'] = $now->timestamp;

        $result = [
            'access_token' => $auth['access_token'],
            'expired_date' => $auth['expired_date'],
            'driver' => new DriverMobileResource($driver)
        ];

        return $result;
    }

    public static function login($request)
    {
        if (auth('drivers')->attempt(['email' => $request->email,
            'password' => $request->password
        ])) {
            return self::getLoginAccess(
                $request,
                self::find(auth('drivers')->user()->id)
            );
        }

        return false;
    }

    public static function updateProfile($request)
    {
        $driver = auth()->user();

        $driver->update($request->only('name', 'email', 'phone_number'));

        if (isset($request->passowrd)) {
            $driver->update(['password' => bcrypt($request->passowrd)]);
        }

        if (isset($request->name)) {
            $name = explode(' ', $request->name);

            if (count($name) > 1) {
                $last_name = $name[count($name) - 1];
            }
            unset($name[count($name) - 1]);
            $driver->first_name = implode(' ', $name);
            $driver->last_name = $last_name;
        }

        if (isset($request->image)) {
            $driver->driver_image = MediaLib::generateImageBase64($request->image);
        }

        $driver->save();
        return $driver;
    }
}