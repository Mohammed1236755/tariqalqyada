<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\City>
 */
class CityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $countries = \App\Models\Country::all();

        return [
            'order'         => random_int(1, 50),
            'name'          => ['ar' => arabicFaker()->country, 'en' => englishFaker()->country],
            'country_id'    => $this->faker->randomElement($countries)->id ?? \App\Models\Country::factory()
        ];
    }
}
