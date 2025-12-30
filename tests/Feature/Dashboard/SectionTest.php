<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Dashboard\Section\Index;
use App\Livewire\Dashboard\Section\Create;
use App\Livewire\Dashboard\Section\Edit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SectionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_sections()
    {
        /** @var Collection */
        $sections = \App\Models\Section::factory()->count(5)->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSeeHtml(
                $sections
                    ->pluck('name')
                    ->toArray()
            );
    }

    public function test_create_sections()
    {
        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Create::class)
            ->set('name', [
                'ar'    => 'اختبار',
                'en'    => 'test'
            ])
            ->call('store');

        $this->assertDatabaseCount('sections', 1);
    }

    public function test_edit_sections()
    {
        /** @var \App\Models\Section */
        $section = \App\Models\Section::factory()->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Edit::class, ['section' => $section])
            ->set('name', [
                'ar'    => 'اختبار',
                'en'    => 'test'
            ])
            ->call('update');

        $this->assertEquals('اختبار', $section->fresh()->getTranslation('name', 'ar'));
        
        $this->assertEquals('test', $section->fresh()->getTranslation('name', 'en'));
    }
}
