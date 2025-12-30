<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\Alert\GeneralResource as AlertResource;
use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        return collectionWithAdditional(
            AlertResource::collection(
                optional(client())
                    ->alerts()
                    ->latest()
                    ->paginate()
            )
        );
    }

    public function markAsRead(Alert $alert)
    {
        $alert->update([
            'read_at' => now(),
        ]);

        return emptyResource();
    }
}
