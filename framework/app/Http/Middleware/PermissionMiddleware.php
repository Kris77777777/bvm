<?php

namespace App\Http\Middleware;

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
        auth()->user()->load('permissions');
        $permissions = auth()->user()->permissions;
        $permissions->load('action', 'module');
        $user_per = [];
        foreach ($permissions as $permission) {
            $user_per[optional($permission->module)->slug . '-' . optional($permission->action)->slug] = true;
        }

        if(!checkUserPermissionAnd($user_per, explode("/", $route_permissions))){
            abort(404);
        }

        $request->attributes->add(['user_per' => $user_per]);

        return $next($request);
    }
}
