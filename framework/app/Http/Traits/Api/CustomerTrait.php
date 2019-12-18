<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Http\Resources\Customer\CustomerMobileResource;
use App\Model\CustomerLoginAccess;
use Illuminate\Support\Facades\Password;

trait CustomerTrait
{
    use BelongToMediaTrait;

    public static function getLoginAccess($request, $customer)
    {
        $token = Password::getRepository()->createNewToken();
        $authorized = $request->header('Authorize');

        CustomerLoginAccess::where('authorized_token', $authorized)->delete();

        $now = DateLib::getNow();

        $auth = CustomerLoginAccess::create([
            'customer_id' => $customer->id,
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
            'customer' => new CustomerMobileResource($customer)
        ];

        return $result;
    }

    public static function login($request)
    {
        if (auth('customers')->attempt(['email' => $request->email,
            'password' => $request->password
        ])) {
            $credential = auth()->user();

            $user = self::with('media')->where('id', $credential->id)->first();

            $auth = self::getLoginAccess(
                $request,
                $credential->id
            );

            $auth['user'] = $user;

            return $auth;
        }

        return false;
    }
}