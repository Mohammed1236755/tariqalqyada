<?php

namespace Modules\Onboarding\Database\Seeders;

use Illuminate\Database\Seeder;

class OnboardingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = \Modules\Onboarding\Models\Onboarding::factory()->count(5)->create();

        // $items->each(function ($item) {
        //     fakeImage($item, 'backgrounds');
        // });
    }
}
