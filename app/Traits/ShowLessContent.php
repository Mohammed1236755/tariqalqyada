<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait ShowLessContent
{
    public function getAttributeWithLessContent($attribute, $amount = 10)
    {
        if (strlen($this->{$attribute}) > $amount) {
            return Str::substr($this->{$attribute}, 0, $amount) . '...';
        }

        return $this->{$attribute};
    }
}
