<?php

namespace App\Http\Middleware;

use App\Core\DateLib;
use App\Model\Driver;
use App\Model\DriverLoginAccess;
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
                // ->whereHas('driver', function ($q) {
                //     $q->whereHas('driver_data', function ($q) {
                //         $q->where('key', 'is_active')
                //             ->where('value', 1);
                //     });
                // })
                ->where('expired_date', '>', DateLib::getNow()->toDateTimeString())
                ->first();

            $driver = $auth->driver  ?? null;

            if($driver){
                auth()->login($driver);
                $request['auth_id'] = $driver->id;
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
