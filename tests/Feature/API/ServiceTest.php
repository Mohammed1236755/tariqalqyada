<?php

namespace Tests\Feature\API;

use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class ServiceTest extends TestCase
{
    use WithFaker, RefreshDatabase ;

    protected function assertServiceStructure(array $service, $type = 'expectedKeys')
    {

        $expectedKeys = [
            'id',
            'name',
            'short_description',
            'description',
            'booking_completed',
            'booking_completed_text',
            'webview',
            'price',
            'payment_methods',
            'has_time_options',
            'select_multi_days',
            'image',
            'have_description',
            'images',
            'icon'
        ];

        $simpleKeys = [
            'id',
            'name',
            'icon',
            'image',
            'thumbnail'
        ];

        foreach ($$type as $key) {
            $this->assertArrayHasKey($key, $service);
        }
        if ($type == 'expectedKeys') {
            // Dynamically check for 'available-dates' based on 'has_time_options'
            if ($service['has_time_options']) {
                $this->assertArrayHasKey('available-dates', $service);
            } else {
                $this->assertArrayNotHasKey('available-dates', $service);
            }

            // Dynamically check for 'questions' if they are loaded
            if (array_key_exists('questions', $service)) {
                $this->assertIsArray($service['questions']);
            }
        }
    }

    // DRY: Centralize the service seeding logic
    protected function seedServices()
    {
        $this->seed(\Database\Seeders\ServiceSeeder::class);
    }


    public function test_services_as_login_client()
    {
        // Act as a client
        Sanctum::actingAs(Client::factory()->create());

        $this->seedServices();

        $response = $this->getJson('/api/services');
        $response->assertSuccessful();

        $services = $response->json('data');
        // Assert the service structure for all services
        // foreach ($services as $serviceData) {
            $this->assertServiceStructure($services[0], 'simpleKeys');
        // }
    }


    public function test_services_for_without_sort_index()
    {
        $this->seedServices();

        $response = $this->getJson('/api/services');
        $response->assertSuccessful();

        $services = $response->json('data');

        // foreach ($services as $serviceData) {
            $this->assertServiceStructure($services[0], 'simpleKeys');
        // }
    }


    public function test_services_filter_using_name_and_categories()
    {
        // Create a service with specific attributes
        $service = Service::factory()->create([
            'visible' => true,
            'has_time_options' => true,
            'time_type' => \App\Models\Service::DAYS, // Example of time type
        ]);

        // Create and sync the category
        $category = ServiceCategory::factory()->create();
        $service->categories()->sync($category->id);

        // Test filtering by name
        $response = $this->getJson("/api/services?name={$service->name}");
        $response->assertSuccessful();

        $services = $response->json('data');
        // foreach ($services as $serviceData) {
            $this->assertServiceStructure($services[0], 'simpleKeys');
        // }

        // Test filtering by category
        $response->assertJsonPath('data.0.name', $service->name);
        $categoryService = ServiceCategory::active()->first();
        $response = $this->getJson("/api/services?category={$categoryService->id}");
        $response->assertSuccessful();

        $services = $response->json('data');
        // foreach ($services as $serviceData) {
            $this->assertServiceStructure($services[0], 'simpleKeys');
        // }
    }

    public function test_services_show()
    {
        $service = Service::factory()->create();

        // Get the details of a specific service
        $response = $this->getJson("/api/services/{$service->id}");
        $response->assertSuccessful();

        $serviceData = $response->json('data');
        $this->assertServiceStructure($serviceData);
    }

    public function test_services_pagination()
    {

        Service::withoutEvents(function () {
            Service::factory(16)->create([
                'visible' => true,
                'has_time_options' => true,
                'time_type' => \App\Models\Service::DAYS,
                'order' => 1, // Set default value for order
            ]);
        });


        $response = $this->getJson('/api/services?page=1');
        $response->assertSuccessful();

        $data = $response->json('data');
        $this->assertCount(15, $data); // Assuming default pagination is 15 per page
    }
}
