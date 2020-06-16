<?php


namespace App\Rules;


use App\Model\Driver;
use Illuminate\Contracts\Validation\Rule;
use Input;
class UniqueContractNumberEdit implements Rule
{
    public function passes($attribute, $value) {
        $contract_no = Driver::meta()
            ->where(function ($query) {
                $query->where('driver_metas.key', '=', 'contract_number')
                    ->where('driver_metas.value', '=', Input::get('contract_number'))
                    ->where('driver_metas.driver_id', '<>', Input::get('id'));
            })->exists();
        if (!$contract_no) {
            return true;
        } else {
            return false;
        }
    }
    public function message() {
        return 'The :attribute has already been taken.';
    }
}