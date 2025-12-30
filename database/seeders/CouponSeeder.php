<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Coupon::factory()->create([
            // 'code'  => '123456',
            'type'  => \App\Models\Coupon::RATE,
        ]);
        \App\Models\Coupon::factory()->create([
            // 'code'  => '123456',
            'model_name'  => 'booking',
            'type'  => \App\Models\Coupon::RATE,
        ]);

        \App\Models\Coupon::factory()->create([
            // 'code'  => '12345',
            'type'  => \App\Models\Coupon::FIXED_AMOUNT,
        ]);
        \App\Models\Coupon::factory()->create([
            // 'code'  => '12345',
            'model_name'  => 'booking',
            'type'  => \App\Models\Coupon::FIXED_AMOUNT,
        ]);
    }
}
