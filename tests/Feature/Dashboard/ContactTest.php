<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Dashboard\Contact\Index;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_index_contacts(): void
    {
        \App\Models\Country::factory()->count(2)->create();

        \App\Models\Section::factory()->count(2)->create();

        \App\Models\Contact::factory()->count(10)->create();

        Livewire::actingAs(
            \App\Models\User::factory()->create()
        )
            ->test(Index::class)
            ->assertSee([
                \App\Models\Contact::latest()->first()->name
            ])
            ->call('setContact', $contact = \App\Models\Contact::latest()->first());

        $this->assertEquals(true, $contact->seen);
    }
}
