<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('application.app_name', 'Ibtikarat');

        $this->migrator->add('application.primary_background_color', '#FFFFFF');
        $this->migrator->add('application.secondary_background_color', '#F4F6F9');
        $this->migrator->add('application.buttons_background_color', '#070707');
        $this->migrator->add('application.buttons_text_color', '#FFFFFF');
        $this->migrator->add('application.home_section_header_background_color', '#FFFFFF');
        $this->migrator->add('application.secondary_section_color', '#F4F6F9');
        $this->migrator->add('application.dusky_section_color', '#000000');
        $this->migrator->add('application.loader_color', '#F4F6F9');

        $this->migrator->add('application.dark_background_color', '#272938');
        $this->migrator->add('application.dark_section_color', '#0FB2C2');
        $this->migrator->add('application.dark_buttons_background_color', '#FFFFFF');
        $this->migrator->add('application.dark_buttons_text_color', '#1D1E2B');
        $this->migrator->add('application.dark_loader_color', '#1D1E2B');

        $this->migrator->add('application.gradient_secondry_color', '#21bfe7');

        $this->migrator->add('application.services_style', '1');

        $this->migrator->add('application.app_icon');
        $this->migrator->add('application.splash');

        $this->migrator->add('application.status_title_ar');
        $this->migrator->add('application.status_title_en');
    }
};
