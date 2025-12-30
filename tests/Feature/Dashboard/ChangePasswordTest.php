<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use Illuminate\Support\Facades\Hash;
use App\Livewire\Dashboard\ChangePassword;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_show_change_password_for_user_in_dashboard(): void
    {
        $response = $this->get('/dashboard/change-password');

        $response->assertRedirect();

        Livewire::actingAs(
            $user = \App\Models\User::factory()->create([
                'password'  => '123456789'
            ])
        )
            ->test(ChangePassword::class)
            ->set('old_password', '123456789')
            ->set('password', 'omar123456')
            ->set('password_confirmation', 'omar123456')
            ->call('save');

        $this->assertTrue(Hash::check('omar123456', $user->fresh()->password));
    }

    public function test_change_password_validation()
    {

        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'password'  => '123456789'
            ])
        )
            ->test(ChangePassword::class)
            ->set('old_password', '1234567890')
            ->set('password', 'omar12345600')
            ->set('password_confirmation', 'omar123456')
            ->call('save')
            ->assertHasErrors([
                'old_password',
                'password'
            ])
            ->set('old_password', '')
            ->set('password', '')
            ->set('password_confirmation', '')
            ->call('save')
            ->assertHasErrors([
                'old_password',
                'password'
            ]);
    }
}
