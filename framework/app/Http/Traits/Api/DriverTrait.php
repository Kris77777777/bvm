<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Http\Resources\Driver\DriverMobileResource;
use App\Model\DriverLoginAccess;
use Illuminate\Support\Facades\Password;

trait DriverTrait
{
    use BelongToMediaTrait;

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
}