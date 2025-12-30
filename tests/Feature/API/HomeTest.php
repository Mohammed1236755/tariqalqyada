<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_initialization()
    {
        \App\Models\Page::factory()->count(6)->create();

        $this->seed(\Database\Seeders\SectionSeeder::class);

        $response = $this->getJson('/api/initialization');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'about_us',
                'youtube',
                'snapchat',
                'x',
                'instagram',
                'tiktok',
                'moyasar_pk',
                'tabby_pk',
                'is_active_moyasar',
                'is_active_tabby',
                'is_active_wallet',
                'is_active_bank_transfer',
                'is_active_applepay',
                'tax',
                'tax_number',
                'is_tax_active',
                'tax_on_merchant',
                'is_english_active',
                'api-version' => [
                    'name',
                    'is_need_update',
                    'must_update',
                    'must_update_ios',
                    'must_update_android',
                ],
                'application_settings' => [
                    'app_name',
                    'app_icon',
                    'primary_background_color',
                    'secondary_background_color',
                    'buttons_background_color',
                    'buttons_text_color',
                    'home_section_header_background_color',
                    'secondary_section_color',
                    'dusky_section_color',
                    'loader_color',
                    'dark_background_color',
                    'dark_section_color',
                    'dark_buttons_background_color',
                    'dark_buttons_text_color',
                    'dark_loader_color',
                    'services_style',
                    'splash',
                    'status_title',
                ],
                'pages' => [
                    [
                        'label',
                        'id',
                        'content',
                        'visible',
                    ]
                ],
                'sections'  => [
                    [
                        'id',
                        'name'
                    ]
                ],
            ]
        ]);
    }

    public function test_home()
    {

        // Create 2 memberships
        \App\Models\Membership::factory()->count(2)->create();

        $this->seed([
            \Database\Seeders\AdvertisementSeeder::class,
            \Database\Seeders\SectionSeeder::class,
            \Database\Seeders\PackageSeeder::class,
            \Database\Seeders\AdvantageSeeder::class,
            \Database\Seeders\AssociationSeeder::class,
            \Database\Seeders\TidingSeeder::class,
            \Database\Seeders\BannerSeeder::class,
        ]);

        $response = $this->getJson('/api/home');

        $response->assertSuccessful();

        // dd($response->json());

        $response->assertJsonStructure([
            'data'  => [
                'advertisements'    => [
                    [
                        'id',
                        'image',
                        'is_popup',
                        'thumbnail'
                    ]
                ],
                'memberships' => [
                    [
                        'id',
                        'name',
                        'description',
                        'image',
                        'cover',
                        'have_description',
                        'has_form',
                        'payment_methods',
                        'advantages' => [
                            [
                                'id',
                                'content',
                            ]
                        ],
                        'packages' => [
                            [
                                'id',
                                'price',
                                'name',
                                'months',
                            ]
                        ],
                    ]
                ],
                'products',
                'associations'  => [
                    [
                        'id',
                        'image',
                        'title',
                        'description',
                        'details',
                        'created_at',
                        'since',
                    ]
                ],
                'tidings'   => [
                    [
                        'id',
                        'title',
                        'description',
                        'details',
                        'image',
                        'thumbnail',
                        'webview',
                        'created_at',
                    ]
                ],
                'services',
                'banners' => [
                    //     [
                    //         'id',
                    //         'url',
                    //         'image',
                    //         'thumbnail',
                    //     ]
                ],
            ]
        ]);
    }
}
