<?php

namespace App\Http\Requests\Api\Issue;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerIssueStoreRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'issue' => 'required'
        ];
    }
}
