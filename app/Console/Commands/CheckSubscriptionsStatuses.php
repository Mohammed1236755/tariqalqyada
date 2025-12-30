<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class CheckSubscriptionsStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-subscriptions-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check Subscriptions Statuses and remider the Almost Finished subscriptions ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('app:check-subscriptions-statuses');

        Subscription::with('client.fcms')
        ->where('status', Subscription::ACTIVE)
            ->chunk(5000, function (Collection $subscriptions) {
                foreach ($subscriptions as $subscription) {

                    if (Carbon::parse($subscription->expire_date)->isPast()) {
                        $subscription->update([
                            'status' => Subscription::EXPIRED,
                        ]);

                        $subscription->client->alerts()->create([
                            'title'   => __(key: 'Reminder', locale: $subscription->client->locale),
                            'content' => __(key: 'Your Subscription Has Been Finished.', locale: $subscription->client->locale),
                            'model'   => 'subscription',
                            'model_id' => $subscription->id,
                        ]);
                    }

                    if ($subscription->daysLeft() <= Carbon::DAYS_PER_WEEK and $subscription->client and !$subscription->notified) {

                        $subscription->update([
                            'notified' => true,
                        ]);

                        $subscription->client->alerts()->create([
                            'title'   => __(key: 'Reminder', locale: $subscription->client->locale),
                            'content' => __(key: 'Your Subscription Almost Finished.', locale: $subscription->client->locale),
                            'model'   => 'subscription',
                            'model_id' => $subscription->id,
                        ]);
                    }
                }
            });
    }
}
