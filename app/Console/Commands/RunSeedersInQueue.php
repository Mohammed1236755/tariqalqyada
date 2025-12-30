<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\GenericCreateJob;
use Illuminate\Support\Carbon;
use Illuminate\Bus\Batch;
use Illuminate\Bus\PendingBatch;
use Illuminate\Support\Facades\Bus;
use Throwable;
class RunSeedersInQueue extends Command
{
    protected $signature = 'seeders:queue';
    protected $description = 'Run seeders with low priority, delays and single attempts';

    private array $seeders = [
        // \Database\Seeders\ClientSeeder::class => 2000,
        // \Modules\Banner\Database\Seeders\BannerSeeder::class => 2000,
        // \Database\Seeders\LocationSeeder::class => 300,
        //  \Database\Seeders\ServiceCategorySeeder::class => 10,
        // \Database\Seeders\ServiceSeeder::class => 10,
        // \Database\Seeders\ServiceQuestionSeeder::class => 1,
        // \Modules\Onboarding\Database\Seeders\OnboardingSeeder::class => 5,
        // \Database\Seeders\AdvertisementSeeder::class => 10,
        // \Database\Seeders\ReelSeeder::class => 10,
        // //  MembershipSeeder::class => 1,
        // \Database\Seeders\AdvantageSeeder::class => 10,
        // \Database\Seeders\SectionSeeder::class => 1,
        // \Database\Seeders\SubscriptionSeeder::class => 100,
        // \Database\Seeders\CategorySeeder::class => 3,
        // \Database\Seeders\ProductSeeder::class => 10,
        // \Database\Seeders\CategoryProductSeeder::class => 10,
        // \Database\Seeders\CouponSeeder::class => 10,
        // \Database\Seeders\ShippingSeeder::class => 1,
        // \Database\Seeders\ContactSeeder::class => 100,
        // \Database\Seeders\WalletPackageSeeder::class => 1,
        // \Database\Seeders\BookingSeeder::class => 100,
        // \Database\Seeders\MessageSeeder::class => 100,
        // \Database\Seeders\OrderSeeder::class => 100,
        // \Database\Seeders\PlaceSeeder::class => 100,
        // \Database\Seeders\RatingSeeder::class => 500,

        // \Modules\Banner\Database\Seeders\BannerSeeder::class => 100,
        \Database\Seeders\StatusSeeder::class => 100,
        \Database\Seeders\PostSeeder::class => 100,
        \Database\Seeders\ComplaintSeeder::class => 100,
        \Database\Seeders\BranchSeeder::class => 100,
        \Modules\Background\Database\Seeders\BackgroundSeeder::class => 300,
        // \Database\Seeders\ClientSeeder::class => 4000,
        // \Database\Seeders\OrderSeeder::class => 1000,
        // \Database\Seeders\BookingSeeder::class => 1000,
    ];

    public function handle()
    {
        $this->info("Starting seeder batches...");

        foreach ($this->seeders as $seeder => $count) {
            $this->processSeederBatch($seeder, $count);
        }

        $this->info("\nAll batches dispatched. Monitor progress with:");
        $this->info("php artisan queue:batches");
        $this->info("php artisan queue:work --queue=low --sleep=20 --tries=1");
    }

    private function processSeederBatch(string $seeder, int $count)
    {
        $jobs = array_map(fn() => new GenericCreateJob($seeder), range(1, $count));

        Bus::batch($jobs)
            ->name(class_basename($seeder)." Seeder")
            ->onQueue('low')
            ->then(function (Batch $batch) use ($seeder) {
                logger()->info("Completed {$seeder} batch", [
                    'id' => $batch->id,
                    'processed' => $batch->processedJobs,
                    'failed' => $batch->failedJobs
                ]);
            })
            ->catch(function (Batch $batch, Throwable $e) use ($seeder) {
                logger()->error("Failed {$seeder} batch", [
                    'id' => $batch->id,
                    'error' => $e->getMessage()
                ]);
            })
            ->dispatch();
        $this->output->write('<fg=cyan>.</>');
    }
}
