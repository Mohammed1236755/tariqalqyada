<?php

namespace Tests\Feature\API;

use App\Enums\Status;
use App\Models\Country;
use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

class ProfileTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_show_profile()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->getJson('/api/profile');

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

    public function test_delete_account()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $response = $this->deleteJson('/api/delete-account');

        $response->assertSuccessful();

        $this->assertNull(\App\Models\Client::find($client->id));
    }

    public function test_update_profile()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $response = $this->postJson('/api/profile', [
            'image' => UploadedFile::fake()->image('test.jpg')
        ]);

        $this->assertTrue(str_contains($client->image(), 'test.jpg'));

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

        $response = $this->postJson('/api/profile', [
            'name'    => $name = 'abdo najjar',
            'email'   => $email = $this->faker->safeEmail,
            'gender'  => \App\Enums\Gender::FEMALE,
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseHas('clients', [
            'name'   => $name,
            'email'  => $email,
            'gender' => \App\Enums\Gender::FEMALE,
        ]);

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

        $response = $this->postJson('/api/profile', [
            'name'    => $name = 'abdo najjar omsama',
            'email'   => $email = $this->faker->safeEmail,
            'gender'  => \App\Enums\Gender::FEMALE,
            'dob'     => $dob = now()->subYears(20),
        ]);

        $response->assertSuccessful();
    }

    public function test_update_profile_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->postJson('/api/profile', [
            'name'    => '',
            'email'   =>  '',
            'gender'  => '',
            'dob'     =>  '',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'name',
            'gender',
            'dob',
        ]);

        //---------------

        $response = $this->postJson('/api/profile', [
            'name'    => 'omar',
        ]);

        $response->assertUnprocessable();

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'name',
        ]);


        //---------------

        $response = $this->postJson('/api/profile', [
            'name'    => 'omar osamas ehab hosni',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'name',
        ]);

        //---------------

        $response = $this->postJson('/api/profile', [
            'email'    => $this->faker->name,
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'email',
        ]);
    }

    public function test_change_phone_number()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create([
                'phone_number'                  => '598414950',
                'registered_using_phone_number' => true
            ])
        );

        \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/profile', [
            'phone_number' => '598414952',
            'country_id'   => Country::KSA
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
                'code_token',
                'locale',
                'image',
                'thumbnail',
            ]
        ]);


        $response = $this->patchJson('/api/phone-number', [
            'phone_number' => $phoneNumber = '598414952',
            'code_token'   => $client->verifiedable->uuid,
            'code'         => '0000'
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

        $this->assertDatabaseHas('clients', ['phone_number' => $phoneNumber]);
    }

    public function test_change_password()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create([
                'status'    => Status::ACTIVE,
                'password'  => bcrypt('password')
            ])
        );

        $response = $this->patchJson('/api/change-password', [
            'old_password'          => 'password',
            'password'              => '123456789',
            'password_confirmation' => '123456789'
        ]);

        $response->assertSuccessful();
    }


    public function test_change_password_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create([
                'status'    => Status::ACTIVE,
                'password'  => bcrypt('password')
            ])
        );

        $response = $this->patchJson('/api/change-password', [
            'old_password'          => 'password1',
            'password'              => '1234567892',
            'password_confirmation' => '123456789'
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'old_password',
            'password',
        ]);
    }
}
