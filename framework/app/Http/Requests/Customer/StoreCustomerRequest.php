<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'customer_type' => 'required',
            'phone_number' => 'required',
            'customer_no' => 'required',
        ];
        if($this->customer_type == 'individual_customer') {
            $rules['id_number'] = 'required|unique:customers,id_number,'.$this->id.',id,deleted_at,NULL';
            $rules['first_name'] = 'required';
            $rules['last_name'] = 'required';
            $rules['id_type'] = 'required';
            $rules['id_issued_date'] = 'required';
            $rules['gender'] = 'required';
            $rules['province_id'] = 'required';
            $rules['district_id'] = 'required';
            $rules['commune_id'] = 'required';
            $rules['village_id'] = 'required';
        }

        if($this->customer_type == 'entity_customer') {
            $rules['entity_name'] = 'required';
            $rules['representative_full_name'] = 'required';
            $rules['registration_number'] = 'required';
            $rules['patent_number'] = 'required';
        }

        if(!$this->id) {
            $rules['password'] = 'required';
        }

        return $rules;
    }
}
