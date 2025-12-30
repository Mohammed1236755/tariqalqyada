<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Client\ProfileResource;

class FCMController extends Controller
{
    public function __construct()
    {
        if (request()->header('Authorization')) {
            $this->middleware('auth:sanctum');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required',
        ]);

        \App\Models\FCM::where('token', $request->token)->forceDelete();

        if (!auth()->check() and !auth('client')->check()) {

            $fcm = \App\Models\FCM::create([
                'token' => $request->token
            ]);

            return customResource([
                'id'    => $fcm->id,
                'token' => $fcm->token
            ]);
        }

        client()->fcms()->updateOrCreate([
            'personal_access_token_id' => client()->currentAccessToken()->id,
        ], [
            'token' => $request->token,
        ]);

        return resourceWithAdditional(ProfileResource::make(client()));
    }
}
