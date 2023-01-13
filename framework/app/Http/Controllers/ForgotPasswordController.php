<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\AdminResetPasswordRequest;
use App\Model\UserForgotPasswordCode;
use App\Model\User;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function verify($email)
    {
        return view('auth.passwords.verify',compact('email'));
    }

    public function submitVerify(Request $request)
    {
        try {
            $verify_code = UserForgotPasswordCode::verifyCode($request->email, $request->code);

            if (!$verify_code) {
                return redirect()->back()->with(['code'=> 'Wrong verify codes']);
            }


         return redirect('/reset/'.$request->email.'/'.$verify_code);

        } catch (Exception $e) {

            return $this->fail($e->getMessage(), 500);
        }
    }

    public function reset($email, $token){
        return view('auth.passwords.reset', compact('email', 'token'));
    }

    public function submitResetPassword(Request $request)
    {
        try {
            // $user = UserForgotPasswordCode::where('email', $request->email)->where('reset_token' ,$request->token)->first();
            // if(!$user) {
            //     return redirect()->back()->with(['not_found_error' => 'This email is invalid']);
            // }
            // $user->delete();

            User::where('email',$request->email)->update([
                'password' => bcrypt($request->password),
            ]);

            return redirect()->route('/');
        } catch (Exception $ex) {

            return $ex->getMessage();
        }
    }

}
