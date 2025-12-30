<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Subscription;
use Illuminate\Auth\Access\HandlesAuthorization;

class SubscriptionPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(Client $client, Subscription $subscription): bool
    {
        return $subscription->client_id == $client->id;
    }
}
