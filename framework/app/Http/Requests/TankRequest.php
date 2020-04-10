<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class TankRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if (Auth::user()->user_type == "S" || Auth::user()->user_type == "O") {
            return true;
        } else {
            abort(404);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'maximum_oil_height' => 'required|regex:/^\d*(\.\d{2})?$/',
            'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/',
            'non_recoverable_amount' => 'required|regex:/^\d*(\.\d{2})?$/',
            'the_amount_of_oil_in_the_air' => 'required|regex:/^\d*(\.\d{2})?$/',
            'mt' => 'required|regex:/^\d*(\.\d{2})?$/',
        ];
    }
}
