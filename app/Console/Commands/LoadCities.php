<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LoadCities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:load-cities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Load all the cities from cities.sql';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::table('cities')->delete();

        $path = public_path('cities.sql');

        $sql = file_get_contents($path);

        DB::unprepared($sql);
    }
}
