<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ApplicationSettings extends Settings
{

    // light mode
    public string $app_name;

    public string|null $app_icon;


    public string $primary_background_color;

    public string $secondary_background_color;

    public string $buttons_background_color;

    public string $buttons_text_color;

    public string $home_section_header_background_color;

    public string $secondary_section_color;

    public string $dusky_section_color;

    public string $loader_color;

    public string $gradient_secondry_color;

    // dark mode
    public string $dark_background_color;

    public string $dark_section_color;

    public string $dark_buttons_background_color;

    public string $dark_buttons_text_color;

    public string $services_style;

    public string $dark_loader_color;

    // splash
    public string|null $splash;

    // title for the status inside the application.
    public string|null $status_title_ar;

    public string|null $status_title_en;

    public static function group(): string
    {
        return 'application';
    }
}
