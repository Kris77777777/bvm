<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class ApiController extends BaseController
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

    /**
     * Array parameters.
     *
     * @var string
     */
    protected $params = [];

    public function getParams($order = 'created_at', $sort = 'desc')
    {
        $this->params['offset'] = request()->get('offset', 0) ?? 0;
        $this->params['limit'] = request()->get('limit', 10) ?? 10;
        $this->params['search'] = request()->get('search');
        $this->params['order'] = request()->get('order', $order) ?? $order;
        $this->params['sort'] = request()->get('sort', $sort) ?? $sort;
    }
}
