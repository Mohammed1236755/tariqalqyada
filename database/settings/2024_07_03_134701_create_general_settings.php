<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;
use Illuminate\Support\Str;

return new class extends SettingsMigration
{

    public function up(): void
    {
        $this->migrator->add('general.x', arabicFaker()->url);
        $this->migrator->add('general.instagram', arabicFaker()->url);
        $this->migrator->add('general.tiktok', arabicFaker()->url);
        $this->migrator->add('general.snapchat', arabicFaker()->url);
        $this->migrator->add('general.youtube', arabicFaker()->url);

        $this->migrator->add('general.tax_number', '54454848415415');
        $this->migrator->add('general.tax', '15');


        $this->migrator->add('general.is_affiliate_active', true);
        $this->migrator->add('general.is_client_affiliate_active', true);

        $this->migrator->add('general.is_tax_active', true);
        $this->migrator->add('general.tax_on_merchant', true);
        $this->migrator->add('general.is_active_moyasar', true);
        $this->migrator->add('general.is_active_applepay', true);
        $this->migrator->add('general.is_active_tabby', true);
        $this->migrator->add('general.is_active_tamara', true);
        $this->migrator->add('general.is_active_wallet', true);
        $this->migrator->add('general.is_active_bank_transfer', true);

        $this->migrator->add('general.is_english_active', true);


        $this->migrator->add('general.moyasar_pk', 'pk_test_xZUWm2GkQugcXZeLn3oMpNWpTdvLfZUNQ4m6ZYy9');
        $this->migrator->add('general.moyasar_sk', 'sk_test_wZfgFpkEzbCgzTeckSJ5qiD2ywd6D5PHW2r2Yq3J');

        $this->migrator->add('general.tabby_pk', 'pk_test_e2d2b3a5-6ab3-483f-b12a-9c8dc20128b4');
        $this->migrator->add('general.tabby_sk', 'sk_test_1945b6e3-e92f-4057-8bdb-909de69c774c');

        $this->migrator->add('general.tamara_token', '');

        $this->migrator->add('general.sms_user_name', Str::random());
        $this->migrator->add('general.sms_user_sender', Str::random());
        $this->migrator->add('general.sms_api_key', Str::random());

        $this->migrator->add('general.about_us_ar', arabicFaker()->sentence());
        $this->migrator->add('general.about_us_en', arabicFaker()->sentence());


        $this->migrator->add('general.bank_number',null);
        $this->migrator->add('general.iban',null);
        $this->migrator->add('general.bank_image',null);
        $this->migrator->add('general.company_name',null);
    }
};
