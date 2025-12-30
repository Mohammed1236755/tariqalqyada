<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Models\ApiVersion;
use Illuminate\Foundation\Testing\WithFaker;
use App\Livewire\Dashboard\ApiVersion\Index;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiVersionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_load_index_versions(): void
    {
        /** @var ApiVersion */
        $model = ApiVersion::create([
            'name'           => 'v1.2',
            'is_need_update' => true,
            'must_update'         => true,
            'must_update_ios'     => true,
            'must_update_android' => true,
        ]);

        // store opeartion
        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSee('v1.2')

            ->set('name', 'v1.3')
            ->call('store');

        $this->assertDatabaseHas('api_versions', ['name' => 'v1.3']);

        // store opeartion
        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSee('v1.2')
            ->set('apiVersion', $model)
            ->set('name', 'v1.1')
            ->call('update');

        $this->assertEquals('v1.1', $model->fresh()->name);
    }
}
