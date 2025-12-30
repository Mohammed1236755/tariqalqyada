<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $count = 30; // Total number of clients to seed
        $this->command->getOutput()->progressStart($count);
        collect(range(0,$count))->chunk(1000)->each(function ($chunk) {
            $this->command->getOutput()->progressAdvance();
            \App\Models\Client::factory()->create();
        });

        $this->command->getOutput()->progressFinish();
    }
}
