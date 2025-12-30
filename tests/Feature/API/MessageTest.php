<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MessageTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_messages()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        \App\Models\Message::factory()->count('10')->create([
            'client_id' => $client
        ]);

        $response = $this->getJson('/api/messages');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'content',
                    'seen_at',
                    'date',
                    'time',
                    'created_at'
                ]
            ]
        ]);
    }
}
