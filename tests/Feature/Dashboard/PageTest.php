<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Dashboard\Page\Index;
use App\Livewire\Dashboard\Page\Edit;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PageTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_pages()
    {
        $page =  \App\Models\Page::create([
            'name'  => [
                'ar'    => 'اختبار',
                'en'    => 'test'
            ],
            'content' => [
                'ar'    => 'مرحبا كيف حالك',
                'en'    => 'test'
            ]
        ]);

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSee([
                $page->name,
                $page->content,
            ]);
    }

    public function test_edit_page()
    {
        $page =  \App\Models\Page::create([
            'name'  => [
                'ar'    => 'اختبار',
                'en'    => 'test'
            ],
            'content' => [
                'ar'    => 'مرحبا كيف حالك',
                'en'    => 'test'
            ]
        ]);

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Edit::class, ['page' => $page])
            ->assertSee([
                $page->name,
                $page->content,
            ])
            ->set('name', [
                'ar'    => 'إختبار',
                'en'    => 'test'
            ])
            ->set('content_ar', 'مرحبا')
            ->set('content_en', 'hello world')
            ->set('visible', false)
            ->call('update');

        $page = $page->fresh();

        $this->assertEquals('إختبار', $page->getTranslation('name', 'ar'));
        $this->assertEquals('test', $page->getTranslation('name', 'en'));

        $this->assertEquals('مرحبا', $page->getTranslation('content', 'ar'));
        $this->assertEquals('hello world', $page->getTranslation('content', 'en'));
    }
}
