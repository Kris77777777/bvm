<?php

namespace App\Http\Controllers\Api;

use App\Core\DateLib;
use App\Http\Requests\Api\Auth\AuthGetAuthorizeCodeRequest;
use App\Model\AuthorizeToken;
use Exception;
use Illuminate\Support\Facades\Password;
use DB;

class AuthController extends ApiController
{
    /**
     * Create login token
     *
     * @param AuthGetAuthorizeCodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAuthorizeCode(AuthGetAuthorizeCodeRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create login access token
            $token = Password::getRepository()->createNewToken();
            $now = DateLib::getNow();
            $auth = AuthorizeToken::create([
                'token' => $token,
                'device_id' => $request['device_id'],
                'device_name' => $request['device_name'],
                'device_info' => $request['device_info'],
                'device_os' => $request['device_os'],
                'expired_date' => $now->addMonths(3)->toDateTimeString()
            ]);

            $auth['expire_date'] = $now->timestamp;
            DB::commit();
            return self::ok([
                'token' => $auth['token'],
                'device_id' => $auth['device_id'],
                'device_name' => $auth['device_name'],
                'device_info' => $auth['device_info'],
                'device_os' => $auth['device_os'],
                'expired_date' => $auth['expire_date']
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }
}
