<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReorderModels extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reorder-models';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reorder Models';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       $models = [
        // \App\Models\Advertisement::class,
        // \App\Models\Association::class,
        // \App\Models\Banner::class,
        \App\Models\Category::class,
        \App\Models\Membership::class,
        \App\Models\Package::class,
        \App\Models\Place::class,
        \App\Models\PlaceCategory::class,
        \App\Models\Post::class,
        \App\Models\Product::class,
        \App\Models\Reel::class,
        \App\Models\Section::class,
        \App\Models\ServiceCategory::class,
        \App\Models\Shipping::class,
        \App\Models\Onboarding::class,
        \App\Models\Service::class,
        \App\Models\Status::class,
        \Modules\Background\Models\Background::class,
        \Modules\Tiding\Models\Tiding::class,
       ];





        foreach ($models as $model) {
            $model::query()->update(['order' => DB::raw('id')]);
        }
    }
}
