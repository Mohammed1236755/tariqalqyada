<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (icons() as $icon) {
            \App\Models\Icon::firstOrCreate([
                'filename'  => $icon['filename'],
                'path'      => $icon['path']
            ]);
        }
    }
}
