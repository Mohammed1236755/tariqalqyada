<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id'         => \App\Models\Client::factory(),
            'service_id'        => \App\Models\Service::factory(),
            'tax'               => 15,
            'payed_by'          => 'moyaser',
            'payment_method'    => \App\Models\Booking::VISA,
            'status'            => \App\Models\Booking::ACTIVE,
        ];
    }
}
