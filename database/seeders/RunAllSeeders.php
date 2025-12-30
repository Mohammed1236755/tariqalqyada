<?php

namespace Database\Seeders;

use App\Jobs\GenericCreateJob;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RunAllSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seeders = [

            // UserSeeder::class => 1,
            // BannerSeeder::class => 1,
            // OnboardingSeeder::class => 1,
            // CountrySeeder::class => 1,
            // ClientSeeder::class => 1,
            // CitySeeder::class => 1,
            // LocationSeeder::class => 1,
            // ServiceCategorySeeder::class => 1,
            // ServiceSeeder::class => 1,
            // ServiceQuestionSeeder::class => 1,
            // TidingSeeder::class => 1,
            // AdvertisementSeeder::class => 1,
            // ReelSeeder::class => 1,
            // SectionSeeder::class => 1,
            // MembershipSeeder::class => 1,
            // AdvantageSeeder::class => 1,
            // PackageSeeder::class => 1,
            // SubscriptionSeeder::class => 1,
            // StorySeeder::class => 1,
            // CategorySeeder::class => 1,
            // ProductSeeder::class => 1,
            // CategoryProductSeeder::class => 1,
            // CouponSeeder::class => 1,
            // ShippingSeeder::class => 1,
            // ContactSeeder::class => 1,
            // WalletPackageSeeder::class => 1,
            // BookingSeeder::class => 1,
            // MessageSeeder::class => 1,
            // AboutSeeder::class => 1,
            // OrderSeeder::class => 1,
            // BannerSeeder::class => 1,
            // StatusSeeder::class => 1,

            // CategorySeeder::class => 5,
            // ServiceCategorySeeder::class => 5,
            // PostSeeder::class => 100,
            // ProductSeeder::class => 250,
            // CouponSeeder::class => 2500,
            ClientSeeder::class => 4000,
            BookingSeeder::class => 1000,
            // SubscriptionSeeder::class => 100000,
            // LocationSeeder::class => 10,
            // ServiceSeeder::class => 10,
            // ServiceQuestionSeeder::class => 10,
            // TidingSeeder::class => 10,
            // ReelSeeder::class => 10,
            // StorySeeder::class => 10,
            // MessageSeeder::class => 10,
            // BannerSeeder::class => 2,
            // StatusSeeder::class => 10,
        ];

        foreach ($seeders as $seeder => $count) {
            $this->command->info("Dispatching $seeder with $count records...");
            for ($i=0; $i < $count ; $i++) {
                GenericCreateJob::dispatch($seeder, $count);
            }
        }

        $this->command->info('All seeders have been dispatched to the queue.');
    }
}
