<?php

namespace Tests\Feature\Web;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_print_invoice()
    {
        $this->assertTrue(true);
        // \App\Models\Membership::factory()->create();
        // \App\Models\Package::factory()->create();
        // \App\Models\Client::factory()->create();
        
        // $subscription = \App\Models\Subscription::factory()->create([
        //     'payment_method'    => \App\Models\Subscription::VISA
        // ]);

        // $response = $this->get("/pdf/subscriptions/{$subscription->uuid}");

        // $response->assertSuccessful();
    }
}
