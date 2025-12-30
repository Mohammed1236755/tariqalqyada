<?php

namespace App\Services;

use Kreait\Firebase\Factory;

class RealtimeDatabaseService
{
    protected $realDatabase;

    public function __construct()
    {
        $firebase = app(Factory::class)
            ->withServiceAccount(config_path('firebase-adminsdk.json'));

        $this->realDatabase = $firebase
            ->withDatabaseUri('https://ibtikarat-f31f6-default-rtdb.firebaseio.com')
            ->createDatabase();
    }

    public function getUnReadCount($clientId)
    {
        return (int) $this->realDatabase->getReference("ibtikaratApp/unreadCount/{$clientId}/count")->getValue();
    }
}
