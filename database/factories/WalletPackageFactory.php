<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class WalletPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'              => ['ar' => arabicFaker()->name, 'en' => englishFaker()->name],
            'balance'           => $this->faker->numberBetween(80, 150),
            'cost'              => $this->faker->numberBetween(50, 100),
        ];
    }
}
