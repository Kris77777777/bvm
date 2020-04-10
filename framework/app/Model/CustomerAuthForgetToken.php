<?php

namespace App\Model;

use App\Core\DateLib;
use App\Core\MailLib;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Password;

class CustomerAuthForgetToken extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'email',
        'phone_number',
        'verify_code',
        'expire_at',
        'is_verified',
        'reset_token'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public static function boot()
    {
        parent::boot();
    }

    /**
     * Generate Forget Code
     *
     * @param $customer
     * @return array
     */
    public static function generateForgetCode($customer){
        $code = '';
        for ($i = 0; $i < 4; $i++) {
            $code .= rand(0, 9);
        }

        $now = DateLib::getNow();
        $expire_minute = 15;
        $authForgetToken = self::create([
            'email' => $customer->email,
            'verify_code' => $code,
            'expire_at' => $now->addMinutes($expire_minute)
        ]);

        // send verification code here
        $data = [
            'code' => $code,
            'name'  => $customer->name
        ];
        $customer = [
            [
                'email' => $customer->email,
                'name'  => $customer->name
            ]
        ];
        MailLib::sendMailUsers('api.mail.verifycode', 'Verify Code', $data, $customer);

        return $authForgetToken;
    }

    /**
     * Verify Code
     *
     * @param $phone_number
     * @param $code
     * @return string
     */
    public static function verifyCode($email, $code) {
        $now = DateLib::getNow();
        $verify = self::where('email', $email)
            ->where('verify_code', $code)
            ->where('is_verified', 0)
            ->where('expire_at', '>', $now->toDateTimeString())
            ->get()
            ->first();
        if($verify){
            $token = Password::getRepository()->createNewToken();
            $verify->reset_token = $token;
            $verify->is_verified = 1;
            $verify->save();
            return $token;
        } else {
            return '';
        }
    }

    /**
     * Verify Forget Token
     *
     * @param $token
     * @param $phone_number
     * @return bool
     */
    public static function verifyForgetToken($token, $email) {
        $verify = self::where('email', $email)
            ->where('reset_token', $token)
            ->get()
            ->first();
        if($verify){
            $verify->delete();
            return true;
        } else {
            return false;
        }
    }
}
