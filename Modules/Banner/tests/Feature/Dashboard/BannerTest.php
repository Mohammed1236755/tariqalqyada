<?php

namespace Modules\Banner\Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use Illuminate\Http\UploadedFile;
use Modules\Banner\Livewire\Banner\Index;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BannerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_create_banner()
    {
        // Store Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Index::class)
            ->set('visible', true)
            ->set('image', UploadedFile::fake()->image('test.jpg'))
            ->call('store');

        $this->assertDatabaseCount('banners', 1);
    }


    public function test_update_banner()
    {
        $banner = \Modules\Banner\Models\Banner::factory()->create();

        // Update Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Index::class)
            ->set('banner', $banner)
            ->set('visible', false)
            ->set('image', UploadedFile::fake()->image('test2.jpg'))
            ->call('update');

        $this->assertDatabaseHas('banners', ['visible' => false]);

        $this->assertDatabaseHas('media', ['model_type' => \Modules\Banner\Models\Banner::class, 'model_id' => $banner->id]);
    }
}
