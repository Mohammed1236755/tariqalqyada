<?php

namespace App\Actions\Client;

use Illuminate\Http\Request;

class SocialiteAction
{
    /**
     * @return \App\Models\Client
     */
    public function execute(Request $request)
    {
        if ($request->email) {
            $client = \App\Models\Client::UpdateOrCreate(
                ['email' => $request->email],
                ['provider'     => $request->provider, 'provider_id'  => $request->provider_id, 'registered_using_socialite' => true],
            );
        }

        if (!$request->email) {
            $client = \App\Models\Client::where('provider_id', $request->provider_id)
                ->where('provider', $request->provider)
                ->firstOr(fn() => \App\Models\Client::create(['provider'  => $request->provider, 'provider_id'  => $request->provider_id, 'registered_using_socialite' => true]));
        }

        if ($request->name and !$client->name) {
            $client->update([
                'name'  => $request->name
            ]);
        }

        return $client;
    }
}
