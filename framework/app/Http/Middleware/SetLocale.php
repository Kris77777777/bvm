<?php

namespace App\Http\Middleware;

use App;
use Closure;

class SetLocale {
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle($request, Closure $next) {
//        if(isset($request->lang_check)) {
//            $lang = $request->lang_check == 'km' ? 'km' : 'en';
//        } else {
//            $lang = session()->get('lang_check') == 'km' ? 'km' : 'en';
//        }
//
//        session()->put('lang_check', $lang);
//        app()->setLocale($lang);

		return $next($request);
	}
}
