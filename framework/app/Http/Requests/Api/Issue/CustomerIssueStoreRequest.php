<?php

namespace App\Http\Requests\Api\Feedback;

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
