<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Core\MediaLib;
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
            return self::getLoginAccess(
                $request,
                self::find(auth('customers')->user()->id)
            );
        }

        return false;
    }

    public static function updateProfile($request)
    {
        $customer = auth()->user();

        $customer->update($request->only('name', 'email'));

        if(isset($request->passowrd)) {
            $customer->update(['password' => bcrypt($request->passowrd)]);
        }

        if($request->phone_number == null || $request->phone_number) {
            $customer->mobno = $request->phone_number;
        }

        if(isset($request->name)) {
            $name = explode(' ', $request->name);

            if(count($name) > 1) {
                $last_name = $name[count($name) - 1];
            }
            unset($name[count($name) - 1]);
            $customer->first_name = implode(' ', $name);
            $customer->last_name = $last_name;
        }

        if(isset($request->image)) {
            $customer->customer_image = MediaLib::generateImageBase64($request->image);
        }

        $customer->save();
        return $customer;
    }
}