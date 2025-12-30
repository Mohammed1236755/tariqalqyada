<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class SendingMessages implements ShouldQueue, ShouldBeUnique
{
    use Queueable, InteractsWithQueue, SerializesModels, Dispatchable;

    public $timeout = 86400;

    /**
     * Create a new job instance.
     */
    public function __construct(protected \App\Models\Correspondence $correspondence)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $options = $this->correspondence->options;

        $filters = $options->filters;

        if ($options->filter_type == \App\Livewire\Dashboard\Correspondence\Create::NO_FILTER) {

            // all clients
            if (in_array(\App\Livewire\Dashboard\Correspondence\Create::ALL_USERS, $options->memberships)) {
                \App\Models\Client::chunk(1000, function ($clients) {
                    foreach ($clients as $client) {
                        $client->createMessage($this->correspondence->content);
                    }
                });
            } else {
                \App\Models\Client::whereHas('subscription.package', function ($query) use ($options) {
                    return $query->whereIn('membership_id', $options->memberships);
                })
                    ->chunk(1000, function ($clients) {
                        foreach ($clients as $client) {
                            $client->createMessage($this->correspondence->content);
                        }
                    });
            }
        }

        if ($options->filter_type == \App\Livewire\Dashboard\Correspondence\Create::FILTER_BY_USERS) {
            foreach (\App\Models\Client::find($options->users) as $client) {
                $client->createMessage($this->correspondence->content);
            }
        }

        if ($options->filter_type == \App\Livewire\Dashboard\Correspondence\Create::FILTERED) {

            \App\Models\Client::when(count($options->memberships) and !in_array(\App\Livewire\Dashboard\Correspondence\Create::ALL_USERS, $options->memberships), function ($query) use ($options) {
                $query->whereHas('subscription.package', function ($query) use ($options) {
                    return $query->whereIn('membership_id', $options->memberships);
                });
            })->when($filters->gender, function ($query) use ($filters) {
                $query->where('gender', $filters->gender);
            })->when($filters->old_from, function ($query) use ($filters) {
                $query->whereDate('dob', '>=', Carbon::parse($filters->old_from));
            })->when($filters->old_to, function ($query) use ($filters) {
                $query->whereDate('dob', '<=', Carbon::parse($filters->old_to));
            })->when($filters->city_id, function ($query) use ($filters) {
                $query->whereHas('location', function ($query) use ($filters) {
                    $query->where('city_id', $filters->city_id);
                });
            })->chunk(1000, function ($clients) {
                foreach ($clients as $client) {
                    $client->createMessage($this->correspondence->content);
                }
            });
        }
    }
}
