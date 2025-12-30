<?php

namespace Modules\Onboarding\Tests\Feature\Dashboard;

use Tests\TestCase;
use Livewire\Livewire;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Onboarding\Livewire\Onboarding\Edit;
use Modules\Onboarding\Livewire\Onboarding\Create;

class OnboardingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_create_onboarding()
    {
        // Store Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Create::class)
            ->set('description', [
                'ar' => $this->faker->sentence(),
                'en' => $this->faker->sentence()
            ])
            ->set('visible', true)
            ->set('image', UploadedFile::fake()->image('test.jpg'))
            ->call('store');

        $this->assertDatabaseCount('onboardings', 1);
    }


    public function test_update_onboarding()
    {
        $onboarding = \Modules\Onboarding\Models\Onboarding::factory()->create();

        // Update Opearation
        Livewire::actingAs(
            \App\Models\User::factory()->create([
                'email' => 'a@a.a',
                'name'  => 'omar'
            ])
        )
            ->test(Edit::class , ['onboarding' => $onboarding])
            ->set('description', [
                'ar' => $this->faker->sentence(),
                'en' => $this->faker->sentence()
            ])
            ->set('visible', false)
            ->set('image', UploadedFile::fake()->image('test.jpg'))
            ->call('update');

        $this->assertDatabaseHas('onboardings', ['visible' => false]);

        $this->assertDatabaseHas('media', ['model_type' => \Modules\Onboarding\Models\Onboarding::class, 'model_id' => $onboarding->id]);
    }
}
