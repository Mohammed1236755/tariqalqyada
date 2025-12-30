<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Country>
 */
class CountryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'     => ['ar' => arabicFaker()->country, 'en' => englishFaker()->country],
            'payload'  => json_encode([
                'phone_code'    => $this->faker->numberBetween(111, 99),
                'iso2'          => $this->faker->countryCode,
                'mobile_digits' => random_int(7, 11),
            ])
        ];
    }
}
