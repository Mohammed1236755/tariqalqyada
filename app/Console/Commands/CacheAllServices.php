<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class CacheAllServices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:all-services';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cache available dates for all services';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Fetch all services
        $services = Service::with(['times', 'paidBookings'])->get();
        logger()->info('cache:all-services runing : ');

        $services->each(function ($service) {

            $cacheKey = $service->getCacheKeyForAvailableDates();
            Cache::forget($cacheKey);
            $service->availableDates();
            $this->info("Cached available dates for service ID: {$service->name}");
        });

        $this->info('All services have been cached successfully.');

        return 0;
    }
}
