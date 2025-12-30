<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AlertTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_in_alerts()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        \App\Models\Alert::factory()->count(10)->create([
            'client_id' => $client->id
        ]);

        $response = $this->getJson('/api/alerts');

        $response->assertSuccessful();

        $response->assertJsonCount(10, 'data.*');

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'title',
                    'content',
                    'model',
                    'model_id',
                    'date',
                    'time',
                    'is_read',
                    'since',
                    'created_at',
                ]
            ]
        ]);
    }

    public function test_mark_as_read_in_alerts()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $alerts = \App\Models\Alert::factory()->count(10)->create([
            'client_id' => $client->id
        ]);

        $alertId = $alerts->get(0)->id;


        $response = $this->patchJson("/api/alerts/{$alertId}/markAsRead");

        $response->assertSuccessful();
    }
}
