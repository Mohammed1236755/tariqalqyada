<?php

namespace App\Http\Controllers\API;

use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use App\Settings\ApplicationSettings;
use Illuminate\Support\Facades\Storage;
use App\Settings\GlobalizationSettings;
use App\Http\Resources\Section\GeneralResource as SectionResource;

class InitializationController extends Controller
{
    public const HOME_PAGINATION = 5;

    public function __construct()
    {
        $this->middleware('cache.response:pages,general-settings,api-version,sections,application-settings,globalization-settings');
    }

    public function __invoke(GeneralSettings $generalSettings, ApplicationSettings $applicationSettings, GlobalizationSettings $globalizationSettings)
    {
        $apiVersion = \App\Models\ApiVersion::latest()->first();

        $bankFile = null;

        if ($generalSettings->bank_image and Storage::disk('public')->exists($generalSettings->bank_image)) {
            $bankFile             =  url(Storage::url($generalSettings->bank_image));
        }

        return customResource([
            'about_us'          => App::islocale(app()->getLocale()) ? $generalSettings->about_us_ar : $generalSettings->about_us_en,
            'youtube'           => $generalSettings->youtube,
            'snapchat'          => $generalSettings->snapchat,
            'x'                 => $generalSettings->x,
            'instagram'         => $generalSettings->instagram,
            'tiktok'            => $generalSettings->tiktok,
            'moyasar_pk'        => $generalSettings->moyasar_pk,
            'tabby_pk'          => $generalSettings->tabby_pk,

            'is_active_moyasar'         => (bool) $generalSettings->is_active_moyasar,
            'is_active_tabby'           => (bool) $generalSettings->is_active_tabby,
            'is_active_tamara'          => (bool) $generalSettings->is_active_tamara,
            'is_active_wallet'          => (bool) $generalSettings->is_active_wallet,
            'is_active_bank_transfer'   => (bool) $generalSettings->is_active_bank_transfer,
            'is_active_applepay'        => (bool) $generalSettings->is_active_applepay,

            'tax'                       => strval($generalSettings->tax),
            'tax_number'                => strval($generalSettings->tax_number),
            'is_tax_active'             => (bool) $generalSettings->is_tax_active,
            'tax_on_merchant'           => (bool) $generalSettings->tax_on_merchant,

            'is_english_active'         => (bool) $generalSettings->is_english_active,

            'bank-data'       => [
                'bank_number'           => optional($generalSettings)->bank_number,
                'iban'                  => optional($generalSettings)->iban,
                'company_name'          => optional($generalSettings)->company_name,
                'bank_file'             => $bankFile,
            ],
            'api-version'       => [
                'name'                => optional($apiVersion)->name ?? 'v1.0.0',
                'is_need_update'      => (bool) optional($apiVersion)->is_need_update ?? false,
                'must_update'         => (bool) optional($apiVersion)->must_update ?? false,
                'must_update_ios'     => (bool) optional($apiVersion)->must_update_ios ?? false,
                'must_update_android' => (bool) optional($apiVersion)->must_update_android ?? false,
            ],
            'tamara'       => [
                'url'           => (config('tamara.mode') == 'live')? config('tamara.live_url') : config('tamara.test_url'),
                'token'         => $generalSettings->tamara_token,
                'mode'          => config('tamara.mode'),
                'country_code'  => config('tamara.country_code'),
                'currency'      => config('tamara.currency'),
            ],
            'application_settings' => [
                'app_name'                              => $applicationSettings->app_name,
                'app_icon'                              => $applicationSettings->app_icon ? url(Storage::url($applicationSettings->app_icon)) : asset('dashboard_assets/assets/images/logo/icon-logo.png'),


                'primary_background_color'              => convertColor($applicationSettings->primary_background_color),
                'secondary_background_color'            => convertColor($applicationSettings->secondary_background_color),
                'buttons_background_color'              => convertColor($applicationSettings->buttons_background_color),
                'buttons_text_color'                    => convertColor($applicationSettings->buttons_text_color),
                'home_section_header_background_color'  => convertColor($applicationSettings->home_section_header_background_color),
                'secondary_section_color'               => convertColor($applicationSettings->secondary_section_color),
                'dusky_section_color'                   => convertColor($applicationSettings->dusky_section_color),
                'loader_color'                          => convertColor($applicationSettings->loader_color),
                'dark_background_color'                 => convertColor($applicationSettings->dark_background_color),
                'dark_section_color'                    => convertColor($applicationSettings->dark_section_color),
                'dark_buttons_background_color'         => convertColor($applicationSettings->dark_buttons_background_color),
                'dark_buttons_text_color'               => convertColor($applicationSettings->dark_buttons_text_color),
                'dark_loader_color'                     => convertColor($applicationSettings->dark_loader_color),
                'gradient_secondry_color'               => convertColor($applicationSettings->gradient_secondry_color),


                'services_style'                        => $applicationSettings->services_style,
                'splash'                                => $applicationSettings->splash ? url(Storage::url($applicationSettings->splash)) : asset('/dashboard_assets/assets/images/spla.png'),
                'status_title'                          => App::islocale(app()->getLocale()) ? $applicationSettings->status_title_ar : $applicationSettings->status_title_en,

                'is_international'                      => (count($globalizationSettings->countries) > 1),
            ],
            'pages' => [
                [
                    'label'   => 'services',
                    'id'      => page(\App\Models\Page::SERVICES)->id,
                    'content' => page(\App\Models\Page::SERVICES)->content,
                    'visible' => (bool) page(\App\Models\Page::SERVICES)->visible,
                ],
                [
                    'label'   => 'terms_and_conditions',
                    'id'      => page(\App\Models\Page::TERMS_AND_CONDITIONS)->id,
                    'content' => page(\App\Models\Page::TERMS_AND_CONDITIONS)->content,
                    'visible' => (bool) page(\App\Models\Page::TERMS_AND_CONDITIONS)->visible,
                ],

                [
                    'label'   => 'privacy',
                    'id'      => page(\App\Models\Page::PRIVACY_AND_POLICY)->id,
                    'content' => page(\App\Models\Page::PRIVACY_AND_POLICY)->content,
                    'visible' => (bool) page(\App\Models\Page::PRIVACY_AND_POLICY)->visible,
                ],
            ],
            'sections'          => SectionResource::collection(
                \App\Models\Section::active()->latest()->get()
            ),
        ]);
    }
}
