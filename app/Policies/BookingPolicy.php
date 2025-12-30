<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Booking;
use Illuminate\Auth\Access\HandlesAuthorization;

class BookingPolicy
{
    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(Client $client, Booking $booking)
    {
        return $booking->client_id == $client->id;
    }
}
