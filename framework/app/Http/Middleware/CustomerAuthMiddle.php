<?php

namespace App\Http\Middleware;

use App\Core\DateLib;
use App\Model\Customer;
use App\Model\CustomerLoginAccess;
use Closure;

class CustomerAuthMiddle
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $must_auth = 1)
    {
        $token = $request->header('Auth');

        if($token) {
            $auth = CustomerLoginAccess::where('access_token', $token)
                ->where('expired_date', '>', DateLib::getNow()->toDateTimeString())
                ->first();

            $customer = Customer::find($auth->customer_id ?? null);

            if($customer){
                auth()->login($customer);
                $request['auth_id'] = $customer->id;
                $request['access_token'] = $token;
                return $next($request);
            } if($must_auth == 1) {
                return  response()->json(['success' => false, 'message' => 'customer unauthorized, not found credential' ], 401);
            }
        } else if ($must_auth == 1) {
            return  response()->json(['success' => false, 'message' => 'customer unauthorized, No token'], 401);
        }

        return $next($request);
    }
}
