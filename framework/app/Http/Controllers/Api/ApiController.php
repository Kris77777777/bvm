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

    public function getParams()
    {
        $this->params['offset'] = request()->get('offset', 0) ?? 0;
        $this->params['limit'] = request()->get('limit', 10) ?? 10;
        $this->params['search'] = request()->get('search');
        $this->params['order'] = request()->get('order', 'created_at') ?? 'created_at';
        $this->params['sort'] = request()->get('sort', 'desc') ?? 'desc';
    }
}
