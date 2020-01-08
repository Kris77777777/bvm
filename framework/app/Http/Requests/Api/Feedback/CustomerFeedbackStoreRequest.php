<?php

namespace App\Http\Requests\Api\Feedback;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerFeedbackStoreRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'note' => 'required'
        ];
    }
}
