<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Location;

class LocationPolicy
{
    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(Client $client, Location $location)
    {
        return $location->client_id == $client->id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(Client $client, Location $location)
    {
        return $location->client_id == $client->id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(Client $client, Location $location)
    {
        return $location->client_id == $client->id;
    }
}
