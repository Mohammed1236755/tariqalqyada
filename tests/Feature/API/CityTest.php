<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CityTest extends TestCase
{
    use RefreshDatabase , WithFaker;

    public function test_city_index()
    {
        \App\Models\City::factory()->count(50)->create();

        $response = $this->getJson('/api/cities');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name'
                ]
            ]
        ]);
    }
}
