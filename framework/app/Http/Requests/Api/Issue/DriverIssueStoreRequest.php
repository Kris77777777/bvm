<?php

namespace App\Http\Requests\Api\Issue;

use App\Http\Requests\Api\DefaultFormRequest;

class DriverIssueStoreRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'trip_issue_id' => 'required',
            'delivery_id' => 'required'
        ];
    }
}
