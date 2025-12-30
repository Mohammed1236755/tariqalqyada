<?php

use Faker\Provider\Lorem;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.application_title', 'Download Ibtikarat');
        $this->migrator->add('site.application_description', arabicFaker()->sentence());
        $this->migrator->add('site.app_store_link', arabicFaker()->url());
        $this->migrator->add('site.google_play_link', arabicFaker()->url());

        $this->migrator->add('site.about_us_title', arabicFaker()->sentence());
        $this->migrator->add('site.about_us_description', arabicFaker()->sentence(10));

        $this->migrator->add('site.trait_title', arabicFaker()->word(2));
        $this->migrator->add('site.traits', []);

        $this->migrator->add('site.download_app_title', arabicFaker()->sentence());
        $this->migrator->add('site.download_app_description', arabicFaker()->sentence(10));


        $this->migrator->add('site.logo',null);

        $this->migrator->add('site.app_image',null);

        $this->migrator->add('site.about_us_image',null);
    }
};
