<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class FCMTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_fcm_store_validation()
    {
        $response = $this->postJson('/api/fcms');

        $response->assertUnprocessable();

        $response->assertJsonValidationErrorFor('token');
    }

    public function test_fcm_store_guest()
    {
        $response = $this->postJson('/api/fcms', [
            'token' => Str::random()
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'token'
            ]
        ]);
    }

    public function test_fcm_store()
    {
        $client = \App\Models\Client::factory()->create();

        $response = $this->postJson('/api/login-face-id', [
            'uuid'          => $client->uuid,
            'device_name'   => 'Iphone 11'
        ]);

        $response->assertSuccessful();

        $token = json_decode($response->getContent(), true)['data']['token'];

        $response = $this->postJson('/api/fcms', [
            'token' => Str::random()
        ], [
            'Authorization' => 'Bearer ' . $token
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'name',
                'email',
                'phone_number',
                'gender',
                'dob',
                'client_random_id',
                'locale',
                'image',
                'thumbnail',
            ]
        ]);
    }
}
