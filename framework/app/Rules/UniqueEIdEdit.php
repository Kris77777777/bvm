<?php


namespace App\Rules;


use App\Model\Driver;
use Illuminate\Contracts\Validation\Rule;
use Input;
class UniqueEIdEdit implements Rule
{
    public function passes($attribute, $value) {

        $emp_id = Driver::meta()
            ->where(function ($query) use ($value) {
                $query->where('driver_metas.key', '=', 'emp_id')
                    ->where('driver_metas.value', '=',  Input::get('employee_id'))
                    ->where('driver_metas.driver_id', '<>', Input::get('id'));
            })->exists();

        if (!$emp_id) {
            return true;
        } else {
            return false;
        }

    }

    /**
     * Get the validation error message.
     *
     * @return string
     */

    public function message() {
        return 'The :attribute has already been taken.';
    }
}