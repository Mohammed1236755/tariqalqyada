<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TidingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_tidings_index()
    {
        $this->seed(\Database\Seeders\TidingSeeder::class);

        $response = $this->getJson('/api/tidings');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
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
            ]
        ]);
    }

    public function test_tiding_show()
    {
        $this->seed(\Database\Seeders\TidingSeeder::class);

        $tiding = \App\Models\Tiding::first();

        $response = $this->getJson("/api/tidings/{$tiding->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'description',
                'details',
                'image',
                'thumbnail',
                'webview',
                'created_at',
            ]
        ]);
    }
}
