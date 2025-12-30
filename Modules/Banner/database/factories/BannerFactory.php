<?php

namespace Modules\Banner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BannerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Banner\Models\Banner::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'url'   => $this->faker->imageUrl
        ];
    }
}
