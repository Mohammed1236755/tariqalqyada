<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Models\Story;
use Illuminate\Http\UploadedFile;
use App\Livewire\Dashboard\Story\Index;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_load_index_page()
    {
        // Store Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(index::class)
            ->set('visible', true)
            ->set('image', UploadedFile::fake()->image('test.jpg'))
            ->call('store');

        $this->assertDatabaseCount('stories', 1);

        // Update Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(index::class)
            ->set('story', $story = \App\Models\Story::first())
            ->set('visible', false)
            ->set('image', UploadedFile::fake()->image('test2.jpg'))
            ->call('update');

        $this->assertDatabaseHas('stories', ['visible' => false]);
        
        $this->assertDatabaseHas('media', ['model_type' => Story::class, 'model_id' => $story->id]);
    }
}
