<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Iban\Validation\Validator;

class ValidIban implements Rule
{
    public function passes($attribute, $value)
    {
        $validator = new Validator();
        return $validator->validate($value);
    }

    public function message()
    {
        return 'رقم IBAN غير صالح.';
    }
}
