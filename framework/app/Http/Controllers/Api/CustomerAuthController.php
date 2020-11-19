<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Customer\Auth\CustomerGenerateForgetCodeRequest;
use App\Http\Requests\Api\Customer\Auth\CustomerLoginRequest;
use App\Http\Requests\Api\Customer\Auth\CustomerResetPasswordRequest;
use App\Http\Requests\Api\Customer\Auth\CustomerVerifyForgetCodeRequest;
use App\Model\Customer;
use App\Model\CustomerAuthForgetToken;
use App\Model\CustomerLoginAccess;
use Illuminate\Http\Request;
use DB;
use Exception;

class CustomerAuthController extends ApiController
{
    public function login(CustomerLoginRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::login($request);
            
            if($customer == 2) {
                return self::fail('Invalid Phone Number or Password.');
            } else if($customer == 1) {
                return self::fail('Customer not yet approved!!.');
            }

            DB::commit();

            return $this->ok($customer);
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
            CustomerLoginAccess::where('access_token', $token)->delete();
            DB::commit();
            return self::ok('Logout Success!');
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function generateForgetCode(CustomerGenerateForgetCodeRequest $request)
    {
        try {
            $customer = Customer::where('email', $request->email)->first();

            if (empty($customer)) {
                return $this->fail('Invalid email address');
            }

            $response = CustomerAuthForgetToken::generateForgetCode($customer);
            return self::ok($response);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function verifyForgetCode(CustomerVerifyForgetCodeRequest $request)
    {
        DB::beginTransaction();
        try {
            $verify_code = CustomerAuthForgetToken::verifyCode($request->email, $request->code);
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

    public function resetPassword(CustomerResetPasswordRequest $request)
    {
        DB::beginTransaction();
        try {
            $verify_code = CustomerAuthForgetToken::verifyForgetToken($request->token, $request->email);
            if(!empty($verify_code)) {
                $customer = Customer::where('email', $request->email)->first();
                $customer->password = bcrypt($request->password);
                $customer->save();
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
