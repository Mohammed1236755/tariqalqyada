<?php

namespace App\Console\Commands;

use App\Models\Notice;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class SendScheduledNotices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-scheduled-notices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled Notices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('app:send-scheduled-notices');

        Notice::where('scheduled', true)
            ->whereNull('sent_at')
            ->whereNotNull('scheduled_at')
            ->chunk(100, function (Collection $notices) {
                foreach ($notices as $notice) {
                    if (Carbon::parse($notice->scheduled_at)->isPast()) {
                        $notice->send();
                    }
                }
            });
    }
}
