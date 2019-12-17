<?php

namespace App\Http\Middleware;

use App\Core\DateLib;
use App\Models\Customer;
use App\Models\CustomerLoginAccess;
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
                ->join('customers', 'customers.id', 'customer_login_accesses.customer_id')
                ->where('customers.enable_status', true)
                ->where('customers.delete_status', false)
                ->where('customer_login_accesses.expired_date', '>', DateLib::getNow()->toDateTimeString())
                ->get(['customers.id'])->first();
            if($auth){
                $customer = Customer::find($auth->id);
                auth()->login($customer);
                $request['auth_id'] = $customer['id'];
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
