<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LocationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_locations_index()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\CitySeeder::class,
            \Database\Seeders\CountrySeeder::class,
            \Database\Seeders\ShippingSeeder::class,
            \Database\Seeders\ShippingSeeder::class,
        ]);

        \App\Models\Location::factory()->count(5)->create([
            'client_id' => $client->id
        ]);

        $response = $this->getJson('/api/locations');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'is_default',
                    'details',
                    'city_id',
                    'city'  => [
                        'id',
                        'name'
                    ],
                    'country',
                    'neighborhood',
                    'phone_number',
                    'shippings' => [
                        [
                            'id',
                            'name',
                            'price',
                            'delivery_time',
                            'image',
                            'thumbnail',
                        ]
                    ],
                    'lng',
                    'lat',
                    'type',
                    'title',
                ]
            ]
        ]);
    }

    public function test_store_location()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\CountrySeeder::class,
            \Database\Seeders\CitySeeder::class
        ]);

        $response = $this->postJson('/api/locations', [
            'city_id'      => \App\Models\City::first()->id,
            'country_id'   => \App\Models\Country::first()->id,
            'details'      => $this->faker->sentence(),
            'phone_number' => '598414952',
            'lat'          => $this->faker->latitude,
            'lng'          => $this->faker->longitude,
            'is_default'   => true,
            'type'         => 'home',
            'title'        => $this->faker->word()
        ]);


        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'is_default',
                'details',
                'city_id',
                'city',
                'phone_number',
                'lng',
                'lat',
                'type',
                'title',
            ]
        ]);
    }

    public function test_store_location_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $response = $this->postJson('/api/locations');

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors([
            'city_id',
            'phone_number',
            'lat',
            'lng',
            'is_default',
            'type',
        ]);
    }

    public function test_show_location()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->getJson("/api/locations/{$location->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'is_default',
                'details',
                'city_id',
                'city',
                'phone_number',
                'lng',
                'lat',
                'type',
                'title',
            ]
        ]);
    }

    public function test_you_cant_show_locations_not_yours()
    {
        $client = \App\Models\Client::factory()->create();

        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->getJson("/api/locations/{$location->id}");

        $response->assertForbidden();
    }

    public function test_update_location()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->patchJson("/api/locations/{$location->id}", [
            'city_id'      => \App\Models\City::first()->id,
            'details'      => $this->faker->sentence(),
            'phone_number' => '598414952',
            'lat'          => $this->faker->latitude,
            'lng'          => $this->faker->longitude,
            'is_default'   => true,
            'type'         => 'home',
            'title'        => $this->faker->word()
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'is_default',
                'details',
                'city_id',
                'city' => [
                    'id',
                    'name'
                ],
                'phone_number',
                'lng',
                'lat',
                'type',
                'title',
            ]
        ]);
    }


    public function test_store_location_that_has_is_default_is_false()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->patchJson("/api/locations/{$location->id}", [
            'city_id'      => \App\Models\City::first()->id,
            'details'      => $this->faker->sentence(),
            'phone_number' => '598414952',
            'lat'          => $this->faker->latitude,
            'lng'          => $this->faker->longitude,
            'is_default'   => false,
            'type'         => 'home',
            'title'        => $this->faker->word()
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'is_default',
                'details',
                'city_id',
                'city' => [
                    'id',
                    'name'
                ],
                'phone_number',
                'lng',
                'lat',
                'type',
                'title',
            ]
        ]);
    }

    public function test_update_location_validation()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->patchJson("/api/locations/{$location->id}", [
            'city_id'      => '',
            'details'      => '',
            'phone_number' => '',
            'lat'          => '',
            'lng'          => '',
            'is_default'   => '',
            'type'         => '',
            'title'        => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors([
            'city_id',
            'phone_number',
            'lat',
            'lng',
            'is_default',
            'type',
        ]);
    }

    public function test_location_destroy()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->deleteJson("/api/locations/{$location->id}");

        $response->assertSuccessful();

        $this->assertNull(\App\Models\Location::find($location->id));
    }

    public function test_you_cant_delete_location_that_you_dont_yours()
    {
        $client = \App\Models\Client::factory()->create();

        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\CitySeeder::class);

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $response = $this->deleteJson("/api/locations/{$location->id}");

        $response->assertForbidden();
    }
}
