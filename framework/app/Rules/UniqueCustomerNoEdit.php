<?php



namespace App\Rules;
use Illuminate\Contracts\Validation\Rule;
use App\Model\Customer;
use Input;

class UniqueCustomerNoEdit implements Rule
{
    public function passes($attribute, $value) {

        $custom_no = Customer::meta()
            ->where(function ($query) use ($value) {
                $query->where('customer_metas.key', '=', 'customer_no')
                    ->where('customer_metas.value', '=', Input::get('customer_no'))
                    ->where('customer_metas.customer_id' ,'<>',Input::get('id'));
            })->exists();

        if (!$custom_no) {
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