<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Dashboard\About\Index;
use App\Livewire\Dashboard\About\Create;
use App\Livewire\Dashboard\About\Edit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

class AboutTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_load_index_abouts(): void
    {
        /** @var Collection */
        $abouts = \App\Models\About::factory()->count(10)->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSeeHtml(
                $abouts->pluck('name')->toArray()
            );
    }

    public function test_load_create_abouts(): void
    {
        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Create::class)
            ->set('name', [
                'ar'    => 'من نحن',
                'en'    => 'about us',
            ])
            ->set('image', UploadedFile::fake()->image('test.png'))
            ->call('store');

        $this->assertDatabaseCount('abouts', 1);
    }

    public function test_load_edit_abouts(): void
    {
        /** @var \App\Models\About */
        $about = \App\Models\About::factory()->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Edit::class, ['about' => $about])
            ->set('name', [
                'ar'    => 'من نحن',
                'en'    => 'about us'
            ])
            ->set('image', UploadedFile::fake()->image('test1.png'))
            ->call('update');

        $about = $about->fresh();

        $this->assertEquals('من نحن', $about->getTranslation('name', 'ar'));
        $this->assertEquals('about us', $about->getTranslation('name', 'en'));
    }
}
