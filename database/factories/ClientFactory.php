<?php

namespace Database\Factories;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $today = now()->startOfYear()->format('Y-m-d'); // Today's date
        $endOfYear = now()->endOfYear()->format('Y-m-d'); // Last day of the current year

        $countries = \App\Models\Country::pluck('id');

        return [
            'name'          => $this->faker->name,
            'email'         => $this->faker->unique()->safeEmail,
            'phone_number'  => $this->faker->numberBetween(590000000, 599999999),
            'country_id'    => $countries->random(),
            'gender'        => \Faker\Factory::create()->randomElement([Gender::MALE, Gender::FEMALE]),
            'created_at'    => $this->faker->dateTimeBetween($today, $endOfYear)
        ];
    }
}
