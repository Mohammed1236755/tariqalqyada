<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_check_coupon()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        \App\Models\Coupon::factory()->create([
            'code'  => 123456
        ]);

        $response = $this->getJson('/api/coupons/123456');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'code',
                'type',
                'value',
                'except_discount_products',
            ]
        ]);
    }


    public function test_check_coupon_invalid()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->getJson('/api/coupons/123456');

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('code');
    }
}
