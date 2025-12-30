<?php

namespace Tests\Feature\API;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_category_index()
    {
        $this->seed(\Database\Seeders\CategorySeeder::class);

        $response = $this->get('/api/categories');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name',
                    'sub_categories' => [
                        [
                            'id',
                            'name'
                        ]
                    ]
                ]
            ]
        ]);
    }

    public function test_show_sub_categories_in_parent_category()
    {
        $this->seed(\Database\Seeders\CategorySeeder::class);

        $category = \App\Models\Category::first();

        $response = $this->get("/api/categories/{$category->id}/subcategories");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'name'
                ]
            ]
        ]);
    }

    public function test_show_products_inside_category()
    {
        \App\Models\CategoryProduct::create([
            'category_id' => $categoryId = \App\Models\Category::factory()->create([
                'visible'   => true
            ])->id,
            'product_id'  => \App\Models\Product::factory()->create([
                'published' => true
            ])->id,
        ]);

        $response = $this->get("/api/categories/{$categoryId}/products");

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
}
