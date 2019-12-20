<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Customer\Auth\CustomerLoginRequest;
use App\Model\Customer;
use App\Model\CustomerLoginAccess;
use Illuminate\Http\Request;
use DB;
use Exception;

class CustomerAuthController extends ApiController
{
//    public function verifyCode(CustomerVerifyForgetCodeRequest $request) {
//        DB::beginTransaction();
//        try {
//            $request->merge(['phone_number' => phone($request->phone_number, 'kh')]);
//            $customer = Customer::verifyCode($request);
//
//            if(!$customer || $customer === -1) {
//                return self::fail(__('messages.validation.invalid_verify_code'));
//            }
//
//            DB::commit();
//            return $this->ok($customer);
//        } catch (Exception $e) {
//            DB::rollback();
//            return $this->fail($e->getMessage(), 500);
//        }
//    }

    /**
     * User Login
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(CustomerLoginRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::login($request);

            if(!$customer) {
                return self::fail('Invalid Email or Password.');
            }

            DB::commit();

            return $this->ok($customer);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    /**
     * User Logout
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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

//    /**
//     * Add Push Token
//     *
//     * @param CustomerAddPushTokenRequest $request
//     * @return \Illuminate\Http\JsonResponse
//     */
//    public function addPushToken(CustomerAddPushTokenRequest $request) {
//        DB::beginTransaction();
//        try{
//            AuthorizeToken::where('push_token', $request->push_token)
//                ->update(['push_token' => null]);
//
//            AuthorizeToken::where('token', $request['authorize_token'])
//                ->update(['push_token' => $request->push_token]);
//
//            DB::commit();
//            return self::ok("Adding push token successfully!");
//        }catch (Exception $ex) {
//            DB::rollback();
//            return self::fail($ex->getMessage(), 500);
//        }
//    }
}
