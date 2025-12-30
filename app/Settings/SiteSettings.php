<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{

    public string|null $logo;

    public string $application_title;
    public string $application_description;
    public string|null $app_image;

    public string|null $app_store_link;
    public string|null $google_play_link;

    public string $about_us_title;
    public string $about_us_description;
    public string|null $about_us_image;

    public string $trait_title;
    public array $traits;

    public string $download_app_title;
    public string $download_app_description;

    public static function group(): string
    {
        return 'site';
    }
}
