<?php

namespace Tests\Feature\API;

use App\Models\CategoryProduct;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class ProductTest extends TestCase
{
    use WithFaker, RefreshDatabase;

    public function test_products_as_login_client()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->getJson('/api/products');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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

    public function test_products_for_with_out_sort_index()
    {
        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->getJson('/api/products');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'images',
                ]
            ]
        ]);
    }

    public function test_products_for_sort_type_price_mosted_ordered_index()
    {
        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->getJson('/api/products?sort=1');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'images',
                ]
            ]
        ]);
    }

    public function test_products_for_sort_type_price_desc_index()
    {
        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->getJson('/api/products?sort=2');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'ordered_price',
                    'images',
                ]
            ]
        ]);
    }

    public function test_products_for_sort_type_price_acs_index()
    {
        $this->seed(\Database\Seeders\ProductSeeder::class);

        $response = $this->getJson('/api/products?sort=3');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'ordered_price',
                    'images',
                ]
            ]
        ]);
    }

    public function test_products_filter_using_name_and_categories()
    {
        $product = \App\Models\Product::factory()->create([
            'published' => true
        ]);
       
        $category = \App\Models\Category::factory()->create();
        
        \App\Models\CategoryProduct::create([
            'category_id'  => $category->id,
            'product_id'   => $product->id
        ]);

        // subcategories

        $response = $this->getJson("/api/products?name={$product->name}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'images',
                ]
            ]
        ]);

        $response->assertJsonPath('data.0.name', $product->name);

        $categoryProduct = CategoryProduct::whereHas('category', function ($query) {
            $query->mainCategory()->active();
        })->first();

        $response = $this->getJson("/api/products?category={$categoryProduct->category_id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'images',
                ]
            ]
        ]);

        $response = $this->getJson("/api/products?subcategories=[{$categoryProduct->category_id}]");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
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
                    'images',
                ]
            ]
        ]);
    }

    public function test_products_show()
    {
        $product = \App\Models\Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertSuccessful();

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
                'images',
            ]
        ]);
    }
}
