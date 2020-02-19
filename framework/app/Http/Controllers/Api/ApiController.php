<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ApiController extends Controller
{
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
