<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_using_face_id()
    {
        $client = \App\Models\Client::factory()->create();

        $response = $this->postJson('/api/login-face-id', [
            'uuid'          => $client->uuid,
            'device_name'   => 'Iphone 11'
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
                'token',
                'client_random_id',
                'locale',
                'image',
                'thumbnail',
                'balance',
                'subscription'
            ]
        ]);
    }

    public function test_login_using_face_id_not_found_face_validation()
    {
        $response = $this->postJson('/api/login-face-id', [
            'uuid'          => Str::uuid(),
            'device_name'   => 'Iphone 11'
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_logout()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()
                ->create()
        );

        $response = $this->deleteJson('/api/logout');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'status',
            'message'
        ]);
    }

    public function test_login()
    {

        \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/login', [
            'phone_number'  => '598414952'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'code_token',
                'phone_number'
            ]
        ]);
    }

    public function test_verify_correct_code()
    {
        \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/login', [
            'phone_number' => '598414952'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'code_token',
                'phone_number'
            ]
        ]);

        $code_token = (json_decode($response->getContent())->data->code_token);

        $verificationCode = \App\Models\VerificationCode::where('uuid', $code_token)->first();

        $this->assertModelExists($verificationCode);

        $response = $this->postJson('/api/verify', [
            'code_token' => $code_token,
            'device_name'    => 'IPhone 15 Pro Max',
            'code'           => $verificationCode->code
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
                'token',
                'client_random_id',
                'locale',
                'image',
                'thumbnail',
                'balance',
                'subscription'
            ]
        ]);
    }

    public function test_verify_wrong_code()
    {
        \App\Models\Country::factory()->create();

        $response = $this->postJson('/api/login', [
            'phone_number' => '598414952'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'code_token',
                'phone_number'
            ]
        ]);

        $code_token = (json_decode($response->getContent())->data->code_token);

        $verificationCode = \App\Models\VerificationCode::where('uuid', $code_token)->first();

        $this->assertModelExists($verificationCode);


        // make sure that the code given is wrong.

        $response = $this->postJson('/api/verify', [
            'code_token' => $code_token,
            'device_name'    => 'IPhone 15 Pro Max',
            'code'           => intval($verificationCode->code) + 1
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors(['code']);
    }

    public function test_resend()
    {
        $response = $this->postJson('/api/resend', [
            'phone_number'  => '598414952'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'code_token',
                'phone_number'
            ]
        ]);
    }

    public function test_enter_name()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()
                ->create([
                    'dob'   => '2020-10-10'
                ])
        );

        $response = $this->patchJson('/api/enter-name', [
            'name'  => 'omar ali'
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
                'balance',
                'subscription'
            ]
        ]);
    }

    public function test_login_password()
    {
        \App\Models\Client::factory()->create([
            'password'      => bcrypt('password'),
            'phone_number'  => '598414952'
        ]);

        $response = $this->postJson('api/login/password', [
            'phone_number' => '598414952',
            'password'     => 'password'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
                'id',
                'uuid',
                'name',
                'email',
                'phone_number',
                'gender',
                'dob',
                'token',
                'client_random_id',
                'locale',
                'image',
                'thumbnail',
                'balance',
                'subscription'
            ]
        ]);
    }

    public function test_login_password_validation()
    {
        \App\Models\Client::factory()->create([
            'password'      => bcrypt('password'),
            'phone_number'  => '598414952'
        ]);

        $response = $this->postJson('api/login/password', [
            'phone_number' => '598414952',
            'password'     => 'wrong_password'
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_resend_password()
    {
        \App\Models\Client::factory()->create([
            'password'      => bcrypt('password'),
            'phone_number'  => '598414952',
            'email'         => 'a@a.a'
        ]);

        $response = $this->postJson('api/resend/password', [
            'email' => 'a@a.a',
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'code_token',
                'email'
            ]
        ]);
    }

    public function test_resend_password_validation()
    {
        \App\Models\Client::factory()->create([
            'password'      => bcrypt('password'),
            'phone_number'  => '598414952',
            'email'         => 'a@a.a'
        ]);

        $response = $this->postJson('api/resend/password', [
            'email' => '598414952',
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors('email');

        $response = $this->postJson('api/resend/password', [
            'email' => 'test@test.com',
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors('email');
    }

    public function test_rest_password_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()
                ->create()
        );

        $response = $this->postJson('/api/rest-password', [
            'password'              => 'test',
            'password_confirmation' => 'test test',
            'code_token'            => '2655645454',
            'code'                  => '454545'
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

        $response->assertJsonValidationErrors([
            'password',
            'code_token',
        ]);
    }

    public function test_rest_password()
    {
        $verifiedable = (
            \App\Models\Client::factory()
            ->create()
        )->verifiedable()->create();


        $response = $this->postJson('/api/rest-password', [
            'password'              => 'password102030',
            'password_confirmation' => 'password102030',
            'code_token'            => $verifiedable->uuid,
            'code'                  => $verifiedable->code,
            'device_name'           => 'IPHONE 11'
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'name',
                'email',
                'phone_number',
                'token',
                'gender',
                'dob',
                'client_random_id',
                'locale',
                'image',
                'thumbnail',
                'balance',
                'subscription'
            ]
        ]);
    }
}
