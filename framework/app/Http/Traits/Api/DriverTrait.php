<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Model\Driver;
use App\Core\MediaLib;
use App\Model\DriverLoginAccess;
use Illuminate\Support\Facades\Password;
use App\Http\Resources\Driver\DriverMobileResource;

trait DriverTrait
{
    use BelongToMediaTrait;

    public function scopeWhereDriverCanBookByCustomerLocationDirections($query)
    {
        return $query->with('driver_vehicle.vehicle.compartments')
                    ->has('driver_vehicle.vehicle.compartments.vehicle')
                    ->whereHas('driver_vehicle.vehicle.compartments', function ($query) {
                        $query->where('compartments.is_booked', 0)
                            ->orWhereNull('compartments.is_booked');
                    });
    }

    public function scopeWhereDriverCanBookByCustomerLocationDirectionsAndByBooking($query, $customer_location_direction_id, $booking_id)
    {
        return $query->with('bookings.customer_location', 'driver_vehicle.vehicle.compartments')
            ->where(function($query) use ($customer_location_direction_id, $booking_id) {
                $query->orWhereDoesntHave('bookings', function ($query) use ($customer_location_direction_id) {
                    $query->whereIn('status', ['pending']);
                })
                ->orwhereHas('bookings', function ($query) use ($customer_location_direction_id, $booking_id) {
                    $query->whereHas('customer_location', function ($query) use ($customer_location_direction_id) {
                        $query->where('direction_id', $customer_location_direction_id);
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

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeInService($query)
    {
        return $query->where('status', true);
    }

    public function scopeResigned($query)
    {
        return $query->where('status', false);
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
        if (auth('drivers')
            ->attempt([
                'phone_number' => $request->phone_number,
                'password' => $request->password,
                'is_active' => true,
                'is_approved' => true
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

    public static function checkExistPhoneNumber($request)
    {
        $driver = self::where('phone_number', $request->phone_number)->first();

        if($driver) return true;

        return false;
    }

    public static function checkApprovedPhoneNumber($request)
    {
        $driver = self::where('phone_number', $request->phone_number)
                ->where('is_approved', true)
                ->first();

        if($driver) return true;

        return false;
    }
}