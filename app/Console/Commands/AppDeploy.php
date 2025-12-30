<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AppDeploy extends Command
{
    protected $signature = 'app:deploy';
    protected $description = 'Run deployment sequence';

    public function handle()
    {
        $this->call('migrate:fresh');
        $this->call('optimize:clear');
        $this->call('optimize');
        $this->call('queue:restart');
        $this->call('operations:process');
        $this->info('Raning seeder in 3');
        for ($i=0; $i < 2; $i++) {
            $this->info(2 - $i);
            sleep(1);
        }
        $this->call('db:seed');

        $this->info('Deployment completed successfully!');
    }
}
