<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if(auth()->user()) {
                $user_per = $request->get('user_per');
                if(!$user_per) {
                    auth()->user()->load('permissions');
                    $permissions = auth()->user()->permissions;
                    $permissions->load('action', 'module');
                    $user_per = [];
                    foreach ($permissions as $permission) {
                        $user_per[$permission->module->slug . '-' . $permission->action->slug] = true;
                    }
                }

                view()->share('user_per', $user_per);
            }

            return $next($request);
        });
    }

    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /*
     * Response success
    */
    public function ok($data = null)
    {
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    /*
     * Response error
    */
    public function fail($data, $code = 400)
    {
        return response()->json(["success" => false, "message" => $data], $code);
    }
}
