<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Order;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(Client $client, Order $order)
    {
        return $order->client_id == $client->id;
    }
}
