<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public null|string $about_us_ar;
    public null|string $about_us_en;
    public null|string $youtube;
    public null|string $snapchat;
    public null|string $x;
    public null|string $instagram;
    public null|string $tiktok;


    public null|string $moyasar_pk;
    public null|string $moyasar_sk;

    public null|string $sms_user_name;
    public null|string $sms_user_sender;
    public null|string $sms_api_key;

    public null|string $tabby_pk;
    public null|string $tabby_sk;

    public null|string $tamara_token;

    public null|bool $is_active_moyasar;
    public null|bool $is_active_tabby;
    public null|bool $is_active_tamara;
    public null|bool $is_active_wallet;
    public null|bool $is_active_bank_transfer;
    public null|bool $is_active_applepay;

    public null|int $tax;
    public null|string $tax_number;
    public null|bool $is_tax_active;
    public null|bool $tax_on_merchant;

    public null|bool $is_affiliate_active;

    public null|bool $is_client_affiliate_active;




    public null|bool $is_english_active;

    public null|string $bank_number;
    public null|string $iban;
    public null|string $bank_image;
    public null|string $company_name;

    public static function group(): string
    {
        return 'general';
    }

    public static function getCrudPermissions(): array
    {
        return [
            'general',
            'tax',
            'affiliate',
            'point',
            'sms',
            'payment',
            'language',
            'countries',
            'site',
            'application',
            'api',
        ];
    }
}
