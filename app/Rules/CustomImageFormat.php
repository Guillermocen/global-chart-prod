<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CustomImageFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ( !is_string($value) && !collect(['jpg', 'png'])->contains($value->extension()) ) {
            $fail('Archivo no válido, sólo se permiten archivos jpeg o png');
        }

    }
}
