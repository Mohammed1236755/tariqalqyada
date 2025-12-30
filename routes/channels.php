<?php

use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('users.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('clients.{id}', function (Client $client, $id) {
    return (int) $client->id === (int) $id;
});

Broadcast::channel('chat', function () {
    return true;
});
