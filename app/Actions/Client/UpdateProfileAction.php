<?php

namespace App\Actions\Client;

use App\Models\Country;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;

class UpdateProfileAction
{
   public function execute(Request $request, \App\Models\Client $client)
   {
      if (
         $client->registered_using_email and $request->country_id != Country::KSA
         or
         $client->registered_using_phone_number and $request->country_id != Country::KSA
         or
         $client->registered_using_socialite and $request->country_id != Country::KSA
      ) {
         $client->update(
            Arr::except($request->validated(), ['email'])
         );

         if ($request->email and ($client->email != $request->email)) {

            $client->verifiedable()->delete();

            $code = $client->verifiedable()->create([
               'email' => $request->email,
            ]);

            $client->code_token = $code->uuid;

            $client->verification_type = 'email';
         }
      }

      if (
         ($client->registered_using_phone_number and $request->country_id == Country::KSA)
         or
         ($client->registered_using_email and $request->country_id == Country::KSA)
         or
         ($client->registered_using_socialite and $request->country_id == Country::KSA)
      ) {

         $client->update(
            Arr::except($request->validated(), ['phone_number', 'country_id'])
         );

         if (
            (
               $request->phone_number and ($client->phone_number != $request->phone_number)
            )
            or
            (
               $request->country_id and ($client->country_id != $request->country_id)
            )
         ) {

            $client->verifiedable()->delete();

            $meta = json_encode(['country_id' => $request->country_id]);

            $code = $client->verifiedable()->create([
               'phone_number' => $request->phone_number,
               'meta'         => $meta
            ]);

            $client->code_token = $code->uuid;

            $client->verification_type = 'phone_number';
         }
      }

      if (!$client->registered_using_phone_number and !$client->registered_using_email and !$client->registered_using_socialite) {
         $client->update($request->validated());
      }
   }
}
