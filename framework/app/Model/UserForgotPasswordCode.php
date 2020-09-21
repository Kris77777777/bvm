<?php

namespace App\Model;

use App\Core\DateLib;
use App\Core\MailLib;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UserForgotPasswordCode extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'email',
        'phone_number',
        'verify_code',
        'password',
        'expired_at',
        'reset_token',
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Static Method
    |--------------------------------------------------------------------------
    */

    /**
     * Generate Reset Code and Send to email
     *
     * @param $user
     * @return mixed
     */
    public static function generateForgetCode($user){
        $code = Str::random(4);
        $now = DateLib::getNow();
        $expire_minute = 15;

        $authForgetToken = self::create([
            'email' => $user->email,
            'verify_code' => $code,
            'expired_at' => $now->addMinutes($expire_minute)
        ]);

        // send verification code here
        $data = [
            'code' => $code,
            'name'  => $user->name
        ];

        $user = [
            [
                'email' => $user->email,
                'name'  => $user->name
            ]
        ];


        MailLib::sendMailUsers('mail.verifycode', 'Verify Code', $data, $user, 'BVM System');

        return $authForgetToken;
    }

    /**
     * Verify Forgot Password Code
     *
     * @param $email
     * @param $code
     * @return string
     */
    public static function verifyCode($email, $code) {
        $now = DateLib::getNow();

        $verify = self::where('email', $email)
            ->where('verify_code', $code)
            ->where('expired_at', '>', $now->toDateTimeString())
            ->first();

        if (!$verify) {
            return false;
        }

        $token = Password::getRepository()->createNewToken();
        $verify->reset_token = $token;
        $verify->save();
        return $token;
    }

    /**
     * Verify Forgot Password Token
     *
     * @param $token
     * @param $email
     * @return bool
     */
    public static function verifyForgetToken($token, $email) {
        $verify = self::where('email', $email)
            ->where('reset_token', $token)
            ->first();

        if (!$verify) {
            return false;
        }

        $verify->delete();
        return true;
    }
}
