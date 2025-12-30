<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GlobalizationSettings extends Settings
{
    public array $countries;

    public static function group(): string
    {
        return 'globalization';
    }
}