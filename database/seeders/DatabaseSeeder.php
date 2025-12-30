<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            BannerSeeder::class,
            OnboardingSeeder::class,
            CountrySeeder::class,
            ClientSeeder::class,
            CitySeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            ServiceQuestionSeeder::class,
            // TidingSeeder::class,
            SectionSeeder::class,
            CouponSeeder::class,
            ContactSeeder::class,
            WalletPackageSeeder::class,
            BookingSeeder::class,
            AboutSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
