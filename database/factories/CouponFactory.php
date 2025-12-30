<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code'  => Str::random('6'),
            'type'  => random_int(\App\Models\Coupon::RATE, \App\Models\Coupon::FIXED_AMOUNT),
            'value' => random_int(10, 25),
            'expire_date' => now()->addCenturies(),
            'except_discount_products' => $this->faker->boolean,
            'model_name' => $this->faker->randomElement(['order','booking']),
            'minimum_purchases' =>  random_int(10, 1000),
            'total_number_of_times_of_use' => random_int(10, 1000),
            'total_number_of_times_of_use_for_one_customer' => random_int(10, 1000),
        ];
    }
}
