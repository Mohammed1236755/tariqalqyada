<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_add_product_to_favorites_and_remove_it_from_it()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $productId = \App\Models\Product::first()->id;


        // add
        $response = $this->postJson("/api/favorites/products/favorite/{$productId}");

        $response->assertSuccessful();

        $response->assertJsonPath('data.is_favorited', true);

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'name',
                'description',
                'sku',
                'quantity',
                'weight',
                'price',
                'has_discount',
                'discouned_price',
                'is_favorited',
                'images',
            ]
        ]);

        // remove 

        $response = $this->postJson("/api/favorites/products/favorite/{$productId}");

        $response->assertSuccessful();

        $response->assertJsonPath('data.is_favorited', false);

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'name',
                'description',
                'sku',
                'quantity',
                'weight',
                'price',
                'has_discount',
                'discouned_price',
                'is_favorited',
                'images',
            ]
        ]);
    }

    public function test_products_favorites()
    {

        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $products = \App\Models\Product::all();

        $productId = $products->get(0)->id;

        $response = $this->postJson("/api/favorites/products/favorite/{$productId}");

        $productId = $products->get(1)->id;

        $response = $this->postJson("/api/favorites/products/favorite/{$productId}");

        $response->assertSuccessful();

        $response = $this->getJson('/api/favorites/products');

        $response->assertSuccessful();

        $response->assertJsonCount(2, 'data');

        $response->assertJsonStructure([
            'data'   => [
                [
                    'id',
                    'name',
                    'description',
                    'sku',
                    'quantity',
                    'weight',
                    'price',
                    'has_discount',
                    'discouned_price',
                    'is_favorited',
                    'images',
                ]
            ]
        ]);
    }
}
