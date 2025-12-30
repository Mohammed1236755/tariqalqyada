<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_membership_index(): void
    {
        $this->seed([
            \Database\Seeders\MembershipSeeder::class,
        ]);

        foreach (\App\Models\Membership::all() as $membership) {

            \App\Models\Advantage::factory()->create([
                'membership_id' => $membership->id
            ]);

            \App\Models\Package::factory()->create([
                'membership_id' => $membership->id
            ]);
        }
    
        $response = $this->get('/api/memberships');

        $response->assertSuccessful();

        $this->assertCount(5 , json_decode($response->getContent() , true)['data'][0]['payment_methods']);

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name',
                    'description',
                    'image',
                    'cover',
                    'have_description',
                    'has_form',
                    'payment_methods',
                    'advantages' => [
                        [
                            'id',
                            'content',
                        ]
                    ],
                    'packages' => [
                        [
                            'id',
                            'price',
                            'name',
                            'months',
                        ]
                    ],
                ]
            ]
        ]);
    }

    public function test_membership_show(): void
    {
        $membership = \App\Models\Membership::factory()->create();

        \App\Models\Advantage::factory()->count(10)->create([
            'membership_id' => $membership->id
        ]);

        \App\Models\Package::factory()->count(10)->create([
            'membership_id' => $membership->id
        ]);

        $response = $this->get("/api/memberships/{$membership->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'name',
                'description',
                'image',
                'cover',
                'have_description',
                'has_form',
                'payment_methods',
                'advantages' => [
                    [
                        'id',
                        'content',
                    ]
                ],
                'packages' => [
                    [
                        'id',
                        'price',
                        'name',
                        'months',
                    ]
                ],
            ]
        ]);
    }
}
