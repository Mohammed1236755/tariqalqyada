<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShippingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_shippings_city()
    {
        $this->seed([
            \Database\Seeders\CitySeeder::class,
            \Database\Seeders\ShippingSeeder::class,
        ]);

        $city = \App\Models\City::whereHas('shippings')->first();

        $response = $this->getJson("api/shippings/{$city->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name',
                    'price',
                    'delivery_time',
                    'cash_on_delivery',
                    'cash_on_delivery_price',
                    'image',
                    'thumbnail',
                ]
            ]
        ]);
    }
}
