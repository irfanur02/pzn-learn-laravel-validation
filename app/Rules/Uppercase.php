<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Uppercase implements ValidationRule
{

    // cara membuat custon rule, dengan perintah
    // php artisan make:rule NamaRule

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value != strtoupper($value)) {
            // ini mengarah ke folder lang\{locale}\validation
            // buat rule dengan nama custom.uppercase
            $fail("validation.custom.uppercase")->translate([
                'attribute' => $attribute,
                'value' => $value
            ]);
        }
    }
}
