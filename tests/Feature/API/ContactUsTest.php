<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContactUsTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_store_contactus()
    {
        $response = $this->postJson('/api/contacts', [
            'name'          => $this->faker->name,
            'email'         => $this->faker->safeEmail,
            'phone_number'  => '598414952',
            'message'       => $this->faker->sentence(),
            'section_id'    => \App\Models\Section::factory()->create()->id,
            'country_id'    => \App\Models\Country::factory()->create()->id,
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'phone_number',
                'message',
                'section_id',
                'country_id'
            ]
        ]);
    }
}
