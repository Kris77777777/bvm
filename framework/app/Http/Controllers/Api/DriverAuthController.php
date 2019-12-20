<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Driver\Auth\DriverLoginRequest;
use App\Model\Driver;
use App\Model\DriverLoginAccess;
use Illuminate\Http\Request;
use DB;
use Exception;

class DriverAuthController extends ApiController
{
//    public function verifyCode(DriverVerifyForgetCodeRequest $request) {
//        DB::beginTransaction();
//        try {
//            $request->merge(['phone_number' => phone($request->phone_number, 'kh')]);
//            $driver = Driver::verifyCode($request);
//
//            if(!$driver || $driver === -1) {
//                return self::fail(__('messages.validation.invalid_verify_code'));
//            }
//
//            DB::commit();
//            return $this->ok($driver);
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
    public function login(DriverLoginRequest $request)
    {
        DB::beginTransaction();
        try {
            $driver = Driver::login($request);

            if(!$driver) {
                return self::fail('Invalid Email or Password.');
            }

            DB::commit();

            return $this->ok($driver);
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
            DriverLoginAccess::where('access_token', $token)->delete();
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
//     * @param DriverAddPushTokenRequest $request
//     * @return \Illuminate\Http\JsonResponse
//     */
//    public function addPushToken(DriverAddPushTokenRequest $request) {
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
