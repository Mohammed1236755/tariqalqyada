<?php

namespace App\Jobs;

use App\Notifications\InformUserForProccessedFile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyUserOfCompletedExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected $modelName,protected $user, protected $fileName,protected $downloadable)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->downloadable->percentage = 100;
        $this->downloadable->save();
        $file = $this->downloadable->addMediaFromDisk($this->fileName , 'public')->toMediaCollection('main');
        $this->user->notify(new InformUserForProccessedFile(filePath: $file->getFullUrl(),model_name: $this->modelName));
    }
}
