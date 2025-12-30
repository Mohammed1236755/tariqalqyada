<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReSizeGalleryInModels extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:resize-gallery';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resize Gallery';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       $models = [
        \App\Models\Place::class,
       ];

        foreach ($models as $model) {

            foreach ($model::query()->get() as $key => $item) {
                $item->addMediaConversion('thumbnail')
                ->performOnCollections('main','gallery')
                ->width(150)
                ->height(150)
                ->nonQueued();

                $item->addMediaConversion('medium_thumbnail')
                    ->performOnCollections('main','gallery')
                    ->width(450)
                    ->height(450)
                    ->nonQueued();
            }

        }
    }
}
