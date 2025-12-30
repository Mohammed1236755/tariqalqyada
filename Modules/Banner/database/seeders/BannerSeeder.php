<?php

namespace Modules\Banner\Database\Seeders;

use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = \Modules\Banner\Models\Banner::factory()->count(5)->create();

        // $items->each(function ($item) {
        //     fakeImage($item, 'backgrounds');
        // });
    }
}
