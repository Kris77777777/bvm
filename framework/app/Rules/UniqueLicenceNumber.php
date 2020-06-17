<?php

namespace App\Rules;
use App\Model\Driver;
use Illuminate\Contracts\Validation\Rule;
use Input;

class UniqueLicenceNumber implements Rule {

	public function passes($attribute, $value) {
		$license_number = Driver::meta()
			->where(function ($query) {
				$query->where('driver_metas.key', '=', 'license_number')
					->where('driver_metas.value', '=', Input::get('license_number'));
			})->exists();
		if (!$license_number) {
			return true;
		} else {
			return false;
		}
	}

	public function message() {
        return 'The :attribute has already been taken.';
	}
}
