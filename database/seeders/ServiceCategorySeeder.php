<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $totalCount = 200; // Total number of clients to seed
        $chunkSize = $totalCount / 10; // Number of clients to process per chunk
        $progressBar = $this->command->getOutput()->createProgressBar($totalCount);

        $progressBar->start();

        collect(range(1, $totalCount))->chunk($chunkSize)->each(function ($chunk) use ($chunkSize, $progressBar) {
            \App\Models\ServiceCategory::factory()
                ->count($chunkSize)
                ->create();

            $progressBar->advance($chunkSize);
        });

        $progressBar->finish();
        $this->command->info("\Service Category seeding complete!");

        // \App\Models\ServiceCategory::factory()
        //     ->count(200)
        //     ->create();
    }
}
