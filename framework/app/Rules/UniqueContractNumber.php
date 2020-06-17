<?php

namespace App\Rules;
use App\Model\Driver;
use App\Model\User;
use Illuminate\Contracts\Validation\Rule;
use Input;

class UniqueContractNumber implements Rule {
	public function passes($attribute, $value) {
		$contract_no = Driver::meta()
			->where(function ($query) {
				$query->where('driver_metas.key', '=', 'contract_number')
					->where('driver_metas.value', '=', Input::get('contract_number'));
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
