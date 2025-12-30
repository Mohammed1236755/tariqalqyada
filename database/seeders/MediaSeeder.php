<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (config('database.default') == 'sqlite') {
            return;
        }

        $models = [
            \App\Models\BookingQuestion::class,
            \App\Models\WalletPackage::class,
            \App\Models\Onboarding::class,
            \App\Models\Tiding::class,
            \App\Models\Client::class,
            \App\Models\About::class,
            \App\Models\Service::class,
            \App\Models\Banner::class
        ];

        foreach ($models as $model) {
            echo "\nStart faking images for {$model} \n";
            foreach ($model::all() as $item) {

                // remove media if exsits
                $item->media()->delete();

                if ($model == \App\Models\BookingQuestion::class) {
                    if ($item->type == 'file') {
                        $item->addMediaFromString(Http::get('https://loremflickr.com/320/240')->body())
                            ->usingFileName('image.jpg')
                            ->toMediaCollection('main');
                    }
                    continue;
                }

                $item->addMediaFromString(Http::get('https://loremflickr.com/320/240')->body())
                    ->usingFileName('image.jpg')
                    ->toMediaCollection('main');

                if ($model == \App\Models\Service::class) {
                    for ($i = 0; $i < rand(2, 6); $i++) {
                        $item->addMediaFromString(Http::get('https://loremflickr.com/320/240')->body())
                            ->usingFileName('gallery_' . $i)
                            ->toMediaCollection('gallery');
                    }
                }
            }
            echo "\nFinished faking images for {$model} \n";
        }
    }
}
