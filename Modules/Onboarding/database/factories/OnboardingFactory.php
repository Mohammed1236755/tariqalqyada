<?php

namespace Modules\Onboarding\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OnboardingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Onboarding\Models\Onboarding::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'description'   => ['ar' => arabicFaker()->sentence(), 'en' => englishFaker()->sentence()]
        ];
    }
}
