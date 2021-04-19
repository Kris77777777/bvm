<?php

namespace App\Http\Controllers;

use App\Model\Permission;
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
                    $permissions = Permission::with('action', 'module')
                                            ->whereHas('roles', function ($q) {
                                                $q
                                                    ->where('enable_status', 1)
                                                    ->whereHas('users', function ($q) {
                                                        $q->where('id', auth()->user()->id);
                                                    });
                                            })
                                            ->get();
                    $user_per = [];
                    foreach ($permissions as $permission) {
                        $user_per[optional($permission->module)->slug . '-' . optional($permission->action)->slug] = true;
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

    public function getErrorMessage($error)
    {
        $msg = [];
        if (is_object($error) || is_array($error)) {
            foreach ($error as $key => $value) {
                $key = str_replace('contents.0.', '', $key);
                $msg['val'][$key] = $value[0];
            }
        } else {
            $msg['msg'] = $error;
        }
        return $msg;
    }

    /*
     * Show not found
    */
    public function showNotFound()
    {
        return view('errors.404');
    }
}
