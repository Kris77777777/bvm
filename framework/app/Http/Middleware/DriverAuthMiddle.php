<?php

namespace App\Http\Middleware;

use App\Core\DateLib;
use App\Models\Driver;
use App\Models\DriverLoginAccess;
use Closure;

class DriverAuthMiddle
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
            $auth = DriverLoginAccess::where('access_token', $token)
                ->join('drivers', 'drivers.id', 'driver_login_accesses.driver_id')
                ->where('drivers.enable_status', true)
                ->where('drivers.delete_status', false)
                ->where('driver_login_accesses.expired_date', '>', DateLib::getNow()->toDateTimeString())
                ->get(['drivers.id'])->first();

            if($auth){
                $driver = Driver::find($auth->id);
                auth()->login($driver);
                $request['auth_id'] = $driver['id'];
                $request['access_token'] = $token;
                return $next($request);
            } if($must_auth == 1) {
                return  response()->json(['success' => false, 'message' => 'driver unauthorized, not found credential' ], 401);
            }
        } else if ($must_auth == 1) {
            return  response()->json(['success' => false, 'message' => 'driver unauthorized, No token'], 401);
        }

        return $next($request);
    }
}
