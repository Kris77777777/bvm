<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller {

	use AuthenticatesUsers;

	protected $redirectTo = '/';

	public function __construct() {
		$this->middleware('guest', ['except' => 'logout']);
	}

	/**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        return [
			'email' => $request->email,
			'password' => $request->password,
			'status' => 'approved'
		];
	}
}
