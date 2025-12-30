<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sections  = \App\Models\Section::all();
        $countries = \App\Models\Country::all();
        return [
            'name'         => $this->faker->name,
            'phone_number' => $this->faker->numberBetween(590000000 , 599999999),
            'email'        => $this->faker->safeEmail(),
            'message'      => $this->faker->sentence(),
            'section_id'   => $this->faker->randomElement($sections)->id,
            'country_id'   => $this->faker->randomElement($countries)->id
        ];
    }
}
