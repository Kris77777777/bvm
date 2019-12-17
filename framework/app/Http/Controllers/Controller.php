<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /*
     * Response success
    */
    public function ok($data = null)
    {
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    /*
     * Response error
    */
    public function fail($data, $code = 400)
    {
        return response()->json(["success" => false, "message" => $data], $code);
    }
}
