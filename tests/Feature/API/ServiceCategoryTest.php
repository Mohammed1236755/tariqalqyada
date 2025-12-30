<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceCategoryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_category_index()
    {
        $this->seed(\Database\Seeders\ServiceCategorySeeder::class);

        $response = $this->get('/api/service-categories');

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
