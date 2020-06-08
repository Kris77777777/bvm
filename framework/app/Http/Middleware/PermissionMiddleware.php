<?php

namespace App\Http\Middleware;

use App\Model\Permission;
use Closure;

class PermissionMiddleware
{
    /**
     * @param $request
     * @param Closure $next
     * @param $route_permissions
     * @return \Illuminate\Http\Response|mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle($request, Closure $next, $route_permissions)
    {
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

        if(!checkUserPermissionAnd($user_per, explode("/", $route_permissions))){
            abort(403);
        }

        $request->attributes->add(['user_per' => $user_per]);

        return $next($request);
    }
}
