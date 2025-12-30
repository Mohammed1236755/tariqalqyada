<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use App\Models\Product;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_order_index_for_loggin_client()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $location = \App\Models\Location::factory()->create([
            'client_id' => $client->id
        ]);

        $this->seed([
            \Database\Seeders\ProductSeeder::class,
        ]);

        $orders =\App\Models\Booking::factory()->count(2)->create([
            'client_id'     => $client->id,
            'status'        =>\App\Models\Booking::ACTIVE,
            'location'      => $location
        ]);

        $orders =\App\Models\Booking::factory()->count(2)->create([
            'client_id'       => $client->id,
            'status'          =>\App\Models\Booking::ACTIVE,
            'shipping_status' =>\App\Models\Booking::DELIVERED,
            'location'        => $location
        ]);


        foreach ($orders as $order) {
            foreach (\App\Models\Product::inRandomOrder()->take($this->faker->numberBetween(1, 5))->get() as $product) {
                $quantity = random_int(3, 10);
                $order->products()->sync([
                    $product->id => [
                        'quantity' =>  $quantity,
                        'cost'     =>  \App\Models\Product::find($product['id'])->viewPrice * $quantity
                    ]
                ]);
            }
        }

        $response = $this->getJson('/api/orders');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'current_orders'    => [
                    [
                        'id',
                        'uuid',
                        'order_number',
                        'location',
                        'products',
                        'total_price_of_products',
                        'discount_value',
                        'total_demand_with_out_tax',
                        'products_tax_value',
                        'products_tax_percentage',
                        'amount',
                        'notes',
                        'payment_method',
                        'payment_method_text',
                        'status',
                        'shipping_status',
                        'shipping_price',
                        'shipping_status_text',
                        'shipping',
                        'since',
                        'created_at',
                    ]
                ],
                'previous_orders'   => [
                    [
                        'id',
                        'uuid',
                        'order_number',
                        'location',
                        'products',
                        'total_price_of_products',
                        'discount_value',
                        'total_demand_with_out_tax',
                        'products_tax_value',
                        'products_tax_percentage',
                        'amount',
                        'notes',
                        'payment_method',
                        'payment_method_text',
                        'status',
                        'shipping_status',
                        'shipping_price',
                        'shipping_status_text',
                        'shipping',
                        'since',
                        'created_at',
                    ]
                ]
            ]
        ]);
    }

    public function test_order_show_for_loggin_client()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed([
            \Database\Seeders\ProductSeeder::class,
        ]);

        $orders =\App\Models\Booking::factory()->count(2)->create([
            'client_id'      => $client->id,
            'status'          =>\App\Models\Booking::ACTIVE,
            'shipping_status' =>\App\Models\Booking::DELIVERED
        ]);

        foreach ($orders as $order) {
            foreach (\App\Models\Product::inRandomOrder()->take($this->faker->numberBetween(1, 5))->get() as $product) {
                $quantity = random_int(3, 10);
                $order->products()->sync([
                    $product->id => [
                        'quantity' =>  $quantity,
                        'cost'     =>  \App\Models\Product::find($product['id'])->viewPrice * $quantity
                    ]
                ]);
            }
        }

        $response = $this->getJson("/api/orders/{$orders->get(0)->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'order_number',
                'location',
                'products',
                'total_price_of_products',
                'discount_value',
                'total_demand_with_out_tax',
                'products_tax_value',
                'products_tax_percentage',
                'amount',
                'notes',
                'payment_method',
                'payment_method_text',
                'status',
                'shipping_status',
                'shipping_price',
                'shipping_status_text',
                'shipping',
                'since',
                'created_at',
            ]
        ]);
    }

    public function test_store_order()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $shipping = \App\Models\Shipping::factory()->create();

        $response = $this->postJson('/api/orders', [
            'products'  => [
                [
                    'id'            => Product::first()->id,
                    'quantity'      => 5
                ],
            ],
            'location_id'       => \App\Models\Location::factory()->create([
                'client_id' => $client->id
            ])->id,
            'payed_by'      => 'moyasar',
            'notes'         => $this->faker->sentence(),
            'shipping_id'   => $shipping->id
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseCount('orders', 1);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'uuid',
                'order_number',
                'location',
                'products' => [
                    [
                        'id',
                        'name',
                        'quantity',
                        'cost',
                        'images',
                    ]
                ],
                'notes',
                'total_price_of_products',
                'discount_value',
                'total_demand_with_out_tax',
                'products_tax_value',
                'shipping',
                'products_tax_percentage',
                'amount',
                'since',
                'created_at',
            ]
        ]);
    }

    public function test_store_order_bank_account()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $shipping = \App\Models\Shipping::factory()->create();

        $response = $this->postJson('/api/orders', [
            'products'  => [
                [
                    'id'            => Product::first()->id,
                    'quantity'      => 5
                ],
            ],
            'location_id'       => \App\Models\Location::factory()->create([
                'client_id' => $client->id
            ])->id,
            'payed_by'      => 'bank_transfer',
            'notes'         => $this->faker->sentence(),
            'receipt'       => UploadedFile::fake()->image('receipt.jpg'),
            'shipping_id'   => $shipping->id

        ]);

        $response->assertSuccessful();

        $this->assertDatabaseCount('orders', 1);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'uuid',
                'order_number',
                'location',
                'products' => [
                    [
                        'id',
                        'name',
                        'quantity',
                        'cost',
                        'images',
                    ]
                ],
                'notes',
                'payment_method',
                'payment_method_text',
                'status',
                'shipping_status',
                'shipping_price',
                'shipping_status_text',
                'shipping',
                'receipt',
                'total_price_of_products',
                'discount_value',
                'total_demand_with_out_tax',
                'products_tax_value',
                'products_tax_percentage',
                'shipping',
                'amount',
                'since',
                'created_at',
            ]
        ]);
    }

    public function test_store_order_bank_account_validation()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $shipping = \App\Models\Shipping::factory()->create();

        $response = $this->postJson('/api/orders', [
            'products'  => [
                [
                    'id'            => Product::first()->id,
                    'quantity'      => 5
                ],
            ],
            'location_id'       => \App\Models\Location::factory()->create([
                'client_id' => $client->id
            ])->id,
            'payed_by'      => 'bank_transfer',
            'shipping_id'   => $shipping->id
        ]);


        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('receipt');
    }

    public function test_store_order_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->postJson('/api/orders', []);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'products',
            'location_id',
            'payed_by',
            'shipping_id'
        ]);
    }
}
