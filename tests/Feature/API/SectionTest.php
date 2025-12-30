<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SectionTest extends TestCase
{
    use WithFaker, RefreshDatabase;

    public function test_sections_index()
    {
        \App\Models\Section::factory()->count(10)->create();

        $response = $this->getJson('/api/sections');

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
