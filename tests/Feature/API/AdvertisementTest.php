<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdvertisementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_advertisements_index()
    {
        $this->seed(\Database\Seeders\AdvertisementSeeder::class);

        $response = $this->getJson('/api/advertisements');

        $response->assertOk();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'image',
                    'is_popup',
                    'thumbnail'
                ]
            ]
        ]);
    }

    public function test_advertisements_popup_index()
    {
        $this->seed(\Database\Seeders\AdvertisementSeeder::class);

        $response = $this->getJson('/api/advertisements/popup');

        $response->assertOk();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'image',
                    'is_popup',
                    'thumbnail'
                ]
            ]
        ]);
    }

    public function test_advertisements_slider_index()
    {
        $this->seed(\Database\Seeders\AdvertisementSeeder::class);

        $response = $this->getJson('/api/advertisements/slider');

        $response->assertOk();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'image',
                    'is_popup',
                    'thumbnail'
                ]
            ]
        ]);
    }

    public function test_advertisements_show()
    {
        $this->seed(\Database\Seeders\AdvertisementSeeder::class);

        $advertisement = \App\Models\Advertisement::first();

        $response = $this->getJson("/api/advertisements/{$advertisement->id}");

        $response->assertOk();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'image',
                'is_popup',
                'thumbnail'
            ]
        ]);
    }

    public function test_clicks_advertisements()
    {
        $this->seed(\Database\Seeders\AdvertisementSeeder::class);

        /** @var \App\Models\Advertisement */
        $advertisement = \App\Models\Advertisement::first();

        $response = $this->patchJson("/api/advertisements/{$advertisement->id}");

        $response->assertOk();

        $this->assertEquals(1, $advertisement->fresh()->clicks);
    }

    public function test_views_advertisements()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        /** @var \App\Models\Advertisement */
        $advertisement = \App\Models\Advertisement::factory()->create();

        $response = $this->patchJson("/api/advertisements/{$advertisement->id}");

        $response->assertOk();

        $this->assertEquals(1, $advertisement->fresh()->views);

        $this->assertEquals(1, \App\Models\AdvertisementSeen::count());
    }
}
