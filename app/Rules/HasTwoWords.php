<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class HasTwoWords implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $wordsCount = count(explode(' ', $value));

        if ($wordsCount > 3) {
            $fail('Max Three Words Name')->translate();
        }

        if ($wordsCount < 2) {
            $fail('Two Words Name')->translate();
        }
    }
}
