<?php

namespace App\Http\Traits\Api;

use App\Core\DateLib;
use App\Core\MediaLib;
use App\Http\Resources\Customer\CustomerMobileResource;
use App\Model\CustomerLoginAccess;
use Illuminate\Support\Facades\Hash;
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
        if (auth('customers')->attempt(['phone_number' => $request->phone_number,
            'password' => $request->password,
        ])) {
            if(!auth('customers')->user()->is_approve){
                return 1;
            }
            return self::getLoginAccess(
                $request,
                self::find(auth('customers')->user()->id)
            );
        }

        return 2;
    }

    public static function updateProfile($request)
    {
        $customer = auth()->user();

        $customer->update($request->only('name', 'email'));

        if($request->phone_number == null || $request->phone_number) {
            $customer->mobno = $request->phone_number;
        }

        if(isset($request->name)) {
            $name = trim($request->name);
            $customer->last_name = (strpos($name, ' ') === false) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
            $customer->first_name = trim( preg_replace('#'.$customer->last_name.'#', '', $name ) );
        }

        if(isset($request->image)) {
            $customer->customer_image = MediaLib::generateImageBase64($request->image);
        }

        $customer->save();
        return $customer;
    }

    public static function updatePassword($request)
    {
        $customer = auth()->user();

        if(Hash::check($request->old_password, $customer->password)) {
            return $customer->update([
                'password' => bcrypt($request->password)
            ]);
        }

        return false;
    }
}