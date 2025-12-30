<?php

namespace App\Observers;

use App\Models\Client;
use Conner\Likeable\LikeCounter;

class ClientObserver
{
    /**
     * Handle the Client "creating" event.
     */
    public function creating(Client $client): void
    {
        do {
            $client_random_id = generateRandomNumber();
        } while (\App\Models\Client::where('client_random_id', $client_random_id)->count());

        $client->client_random_id = $client_random_id;
    }

    public function saving(Client $client): void
    {
        unset($client->code_token);
    }

    public function created(Client $client): void
    {
        // $client->generateQR();
    }

    public function deleted(Client $client): void
    {
        $client->deleteLikes();
    }

    public function forceDeleted(Client $client): void
    {
        $client->deleteLikes();
    }
}
