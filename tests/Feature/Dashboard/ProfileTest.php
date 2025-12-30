<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\Dashboard\Profile;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProfileTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_show_profile_for_user_in_dashboard(): void
    {
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Profile::class)
            ->assertSet('email', 'a@a.a')
            ->assertSet('name', 'omar');
    }

    public function test_change_name_and_email()
    {
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Profile::class)
            ->set('email', 'abdo@abdo.com')
            ->set('name', 'Abdullah')
            ->call('save');

        $this->assertDatabaseHas('users', ['email' => 'abdo@abdo.com', 'name' => 'Abdullah']);
    }

    public function test_profile_from_validation()
    {
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Profile::class)
            ->set('email', 'abdo')
            ->set('name', '')
            ->call('save')
            ->assertHasErrors([
                'name',
                'email'
            ]);
    }
}
