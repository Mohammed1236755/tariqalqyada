<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReelTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_reels_index_guest()
    {
        $this->seed([
            \Database\Seeders\ClientSeeder::class,
            \Database\Seeders\ReelSeeder::class,
        ]);

        $response = $this->getJson('/api/reels');

        $response->assertSuccessful();

        $response->assertJsonMissingPath('data.*.is_liked');

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'video',
                    'comments_count',
                    'likes_count',
                ]
            ]
        ]);
    }

    public function test_reels_index_auth()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\ClientSeeder::class,
            \Database\Seeders\ReelSeeder::class,
        ]);

        $response = $this->getJson('/api/reels');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'video',
                    'comments_count',
                    'likes_count',
                    'is_liked',
                ]
            ]
        ]);
    }

    public function test_reels_comments_index()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\ClientSeeder::class,
            \Database\Seeders\ReelSeeder::class,
        ]);

        $reel = \App\Models\Reel::first();

        $response = $this->getJson("/api/reels/{$reel->id}/comments");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'user',
                    'content',
                    'created_at',
                    'since'
                ]
            ]
        ]);
    }

    public function test_reels_comments_show()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $reel = \App\Models\Reel::factory()->create();

        $response = $this->getJson("/api/reels/{$reel->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'video',
                'comments_count',
                'likes_count',
                'is_liked'
            ]
        ]);
    }

    public function test_reels_comments_store()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $reel = \App\Models\Reel::factory()->create();

        $response = $this->postJson("/api/reels/{$reel->id}/comments", [
            'content'   => $this->faker->sentence()
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'user',
                'content',
                'created_at',
                'since'
            ]
        ]);

        $response = $this->getJson("/api/reels/{$reel->id}");

        $response->assertSuccessful();

        $response->assertJsonPath('data.comments_count', 1);
    }

    public function test_reels_comments_store_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\ClientSeeder::class,
            \Database\Seeders\ReelSeeder::class,
        ]);

        $reel = \App\Models\Reel::first();

        $response = $this->postJson("/api/reels/{$reel->id}/comments", [
            'content'   => ''
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('content');
    }

    public function test_reel_likes_index()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ReelSeeder::class);

        $reel = \App\Models\Reel::first();

        $response = $this->getJson("/api/reels/{$reel->id}/likes");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'user',
                    'created_at',
                    'since',
                ]
            ]
        ]);
    }

    public function test_reel_toggle_like_by_client()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $reel = \App\Models\Reel::factory()->create();

        // like
        $response = $this->postJson("/api/reels/{$reel->id}/toggle-likes");

        $response->assertSuccessful();

        $response->assertJsonPath('data.likes_count', 1);

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'video',
                'comments_count',
                'likes_count',
                'is_liked'
            ]
        ]);

        // unlike

        $response = $this->postJson("/api/reels/{$reel->id}/toggle-likes");

        $response->assertSuccessful();

        $response->assertJsonPath('data.likes_count', 0);

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'video',
                'comments_count',
                'likes_count',
                'is_liked'
            ]
        ]);
    }
}
