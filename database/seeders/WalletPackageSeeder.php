<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class WalletPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\WalletPackage::factory()->count(20)->create();
    }
}
