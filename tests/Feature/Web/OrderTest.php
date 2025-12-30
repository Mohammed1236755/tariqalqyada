<?php

namespace Tests\Feature\Web;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_print_order_invoice()
    {
        \App\Models\Country::factory()->create();
        \App\Models\Shipping::factory()->create();
        // $this->assertTrue(true);
        $order =\App\Models\Booking::factory()->create([
            'client_id'         => \App\Models\Client::factory()->create()->id,
            'payment_method'    =>\App\Models\Booking::VISA
        ]);

        $response = $this->get("/pdf/orders/{$order->uuid}");

        $response->assertSuccessful();
    }
}
