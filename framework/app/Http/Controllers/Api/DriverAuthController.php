<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Driver\Auth\DriverGenerateForgetCodeRequest;
use App\Http\Requests\Api\Driver\Auth\DriverResetPasswordRequest;
use App\Http\Requests\Api\Driver\Auth\DriverVerifyForgetCodeRequest;
use App\Http\Requests\Api\Driver\Auth\DriverLoginRequest;
use App\Model\DriverAuthForgetToken;
use App\Model\Driver;
use App\Model\DriverLoginAccess;
use Illuminate\Http\Request;
use DB;
use Exception;

class DriverAuthController extends ApiController
{
    public function login(DriverLoginRequest $request)
    {
        DB::beginTransaction();
        try {
            $exit_phone_number = Driver::checkExistPhoneNumber($request);
            if(!$exit_phone_number) {
                return self::fail(__('validation.not_exist', [
                    'attribute' => __('fleet.phone')
                ]));
            }

            $approved_phone_number = Driver::checkApprovedPhoneNumber($request);
            if(!$approved_phone_number) {
                return self::fail(__('validation.not_yet_approved', [
                    'attribute' => __('fleet.phone')
                ]));
            }

            $driver = Driver::login($request);

            if(!$driver) {
                return self::fail(__('validation.invalid_credential', [
                    'attribute1' => __('fleet.phone'),
                    'attribute2' => __('fleet.password'),
                ]));
            }

            DB::commit();

            return $this->ok($driver);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function logout(Request $request)
    {
        DB::beginTransaction();
        try {
            $token = $request->header('Auth');
            DriverLoginAccess::where('access_token', $token)->delete();
            DB::commit();
            return self::ok('Logout Success!');
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function generateForgetCode(DriverGenerateForgetCodeRequest $request)
    {
        try {
            $driver = Driver::where('email', $request->email)->first();

            if (empty($driver)) {
                return $this->fail('Invalid email address');
            }

            $response = DriverAuthForgetToken::generateForgetCode($driver);
            return self::ok($response);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function verifyForgetCode(DriverVerifyForgetCodeRequest $request)
    {
        DB::beginTransaction();
        try {
            $verify_code = DriverAuthForgetToken::verifyCode($request->email, $request->code);
            DB::commit();
            if(!empty($verify_code)) {
                return self::ok([
                    'token' => $verify_code
                ]);
            } else {
                return self::fail('Verify code is invalid');
            }
        } catch (Exception $ex) {
            DB::rollback();
            return self::fail($ex->getMessage(), 500);
        }
    }

    public function resetPassword(DriverResetPasswordRequest $request)
    {
        DB::beginTransaction();
        try {
            $verify_code = DriverAuthForgetToken::verifyForgetToken($request->token, $request->email);
            if(!empty($verify_code)) {
                $driver = Driver::where('email', $request->email)->first();
                $driver->password = bcrypt($request->password);
                $driver->save();
                DB::commit();
                return self::ok('Reset password successfully');
            } else {
                DB::rollback();
                return self::fail('Expired token');
            }
        } catch (Exception $ex) {
            DB::rollback();
            return self::fail($ex->getMessage(), 500);
        }
    }
}
