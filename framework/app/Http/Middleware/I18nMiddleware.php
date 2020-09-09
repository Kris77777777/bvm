<?php

namespace App\Http\Middleware;

use Closure;

class I18nMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $locale = $request->header('Locale');

        if(in_array($locale, ['km', 'en'])) app()->setLocale($locale);

        return $next($request);
    }
}
