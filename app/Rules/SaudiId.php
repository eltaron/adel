<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class SaudiId implements Rule
{
    public function passes($attribute, $value)
    {
        // تحقق من أن الرقم يتكون من 10 أرقام ويبدأ بـ 1 أو 2
        if (!preg_match('/^[1-2][0-9]{9}$/', $value)) {
            return false;
        }

        // التحقق باستخدام خوارزمية Mod 10 (الخاصة بالأحوال المدنية)
        return $this->isValidMod10($value);
    }

    protected function isValidMod10($id)
    {
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $digit = (int) $id[$i];
            if ($i % 2 == 0) {
                $double = $digit * 2;
                $sum += ($double > 9) ? $double - 9 : $double;
            } else {
                $sum += $digit;
            }
        }
        return $sum % 10 === 0;
    }

    public function message()
    {
        return 'رقم الهوية غير صالح.';
    }
}
