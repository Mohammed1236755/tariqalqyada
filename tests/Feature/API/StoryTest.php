<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_stories_index()
    {
        \App\Models\Story::factory()->count(3)->create();

        $response = $this->getJson('/api/backgrounds');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'image',
                    'thumbnail'
                ]
            ]
        ]);
    }
}
