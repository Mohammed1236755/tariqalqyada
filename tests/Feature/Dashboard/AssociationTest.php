<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\WithFaker;
use App\Livewire\Dashboard\Association\Index;
use App\Livewire\Dashboard\Association\Create;
use App\Livewire\Dashboard\Association\Edit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

class AssociationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_load_index_associations()
    {
        \App\Models\About::factory()->count(5)->create();

        /** @var Collection */
        $associations = \App\Models\Association::factory()->count(10)->create();

        $titles = $associations->map(function ($item) {
            return $item->title;
        })
        ->toArray();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )->test(Index::class)
            ->assertSeeHtml(
                $titles
            );
    }

    public function test_load_create_associations()
    {
        /** @var \App\Models\About */
        $about = \App\Models\About::factory()->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )->test(Create::class)
            ->set('title', [
                'ar' => 'arabic test',
                'en' => 'english test'
            ])
            ->set('description', [
                'ar' => 'arabic test',
                'en' => 'english test'
            ])
            ->set('details_ar', 'arabic details')
            ->set('details_en', 'english details')
            ->set('about_id', $about->id)
            ->set('image', UploadedFile::fake()->image('test2.jpg'))
            ->call('store');

        $this->assertDatabaseCount('associations', 1);
    }

    public function test_load_edit_associations()
    {
        \App\Models\About::factory()->create();

        /** @var \App\Models\Association */
        $association = \App\Models\Association::factory()->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )->test(Edit::class, ['association' => $association])
            ->set('title', [
                'ar' => 'arabic test',
                'en' => 'english test'
            ])
            ->set('description', [
                'ar' => 'arabic test',
                'en' => 'english test'
            ])
            ->set('details_ar', 'arabic details')
            ->set('details_en', 'english details')
            ->set('about_id', $about_id = \App\Models\About::factory()->create()->id)
            ->set('image', UploadedFile::fake()->image('test2.jpg'))
            ->call('update');

        $association = $association->fresh();

        $this->assertEquals('arabic test', $association->getTranslation('title', 'ar'));
        $this->assertEquals('english test', $association->getTranslation('title', 'en'));

        $this->assertEquals('arabic test', $association->getTranslation('description', 'ar'));
        $this->assertEquals('english test', $association->getTranslation('description', 'en'));


        $this->assertEquals('arabic details', $association->getTranslation('details', 'ar'));
        $this->assertEquals('english details', $association->getTranslation('details', 'en'));

        $this->assertEquals($about_id, $association->about_id);
    }
}
