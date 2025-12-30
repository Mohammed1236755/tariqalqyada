<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_onboardings_index(): void
    {
        $this->seed(\Database\Seeders\OnboardingSeeder::class);

        $response = $this->getJson('/api/onboardings');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'description',
                    'image',
                    'thumbnail',
                ]
            ],
            'status',
            'message'
        ]);
    }
}
