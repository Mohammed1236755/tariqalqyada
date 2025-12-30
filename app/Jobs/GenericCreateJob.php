<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

class GenericCreateJob implements ShouldQueue
{
    use Batchable,Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public $tries = 1;  // Only 1 attempt
    public $backoff = 20; // Wait 20 seconds before retry (but with tries=1 this won't be used)

    public function __construct(public string $modelClass)
    {
        $this->onQueue('low'); // Low priority queue
        $this->delay(now()->addSeconds(20)); // 20-second delay
    }


    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $seeder = app()->make($this->modelClass);

        // if (method_exists($this->modelClass, 'setCommand')) {
        //     $seeder->setCommand($this->command);
        // }

        $seeder->run();

    }
}
