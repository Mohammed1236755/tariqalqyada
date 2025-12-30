<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AssociationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_association_index()
    {
        \App\Models\Association::factory()->count(15)->create();

        $response = $this->getJson('/api/associations');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'image',
                    'title',
                    'description',
                    'details',
                    'created_at',
                    'since',
                ]
            ]
        ]);
    }
}
