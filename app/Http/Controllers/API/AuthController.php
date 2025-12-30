<?php

namespace App\Http\Controllers\API;

use App\Models\Country;
use App\Models\Client;
use App\Rules\HasTwoWords;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\VerificationCode;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rules\Password;
use App\Http\Resources\Client\LoginResource;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\Client\ProfileResource;
use App\Http\Resources\VerificationCode\GeneralResource as VerificationCodeResource;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'phone_number'       => ['required', 'max:255', 'regex:/^5[0-9]{8}$/'],
        ], [
            'phone_number.regex' => __('It should be 9 digits minimum'),
        ]);

        /** @var  \App\Models\Client */
        $client = Client::where('phone_number', $request->phone_number)
            ->where('country_id', Country::KSA)
            ->first();

        if (!$client) {
            $client = Client::create([
                'phone_number'                   => $request->phone_number,
                'registered_using_phone_number'  => true,
                'country_id'                     => \App\Models\Country::KSA
            ]);
        }

        if (!$client->fresh()->status) {
            throw ValidationException::withMessages([
                'user' => __('User is inactive.'),
            ]);
        }

        /** @var \App\Models\VerificationCode */
        $verifiedable = $client->verifiedable;

        if (!$verifiedable or ($verifiedable and Carbon::parse($verifiedable->created_at)->addMinute()->isPast())) {
            $verifiedable = $client->verifiedable()->create();
        }

        return resourceWithAdditional(
            VerificationCodeResource::make(
                $verifiedable
            )
        );
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code_token'  => ['required', 'max:255', Rule::exists('verification_codes', 'uuid')->withoutTrashed()],
            'device_name' => ['required', 'max:255'],
            'code'        => ['required'],
        ]);

        $verification = VerificationCode::where('uuid', $request->code_token)->first();

        $verification->load('verifiedable');

        if (!$verification->verifiedable instanceof Client) {
            throw ValidationException::withMessages([
                'code' => __('Wrong code.'),
            ]);
        }

        if (!$verification || $verification->code != $request->code) {
            throw ValidationException::withMessages([
                'code' => __('Wrong code.'),
            ]);
        }

        if (!$verification->verifiedable->fresh()->status) {
            throw ValidationException::withMessages([
                'user' => __('User is inactive.'),
            ]);
        }

        $verification->verifiedable->update([
            'api_token' => $verification->verifiedable->generateToken(),
        ]);

        return resourceWithAdditional(
            LoginResource::make(
                tap($verification->verifiedable, function () use ($verification) {
                    $verification->delete();
                })
            )
        );
    }

    public function loginFaceId(Request $request)
    {
        $request->validate([
            'uuid'        => 'required',
            'device_name' => 'required',
        ]);

        /** @var \App\Models\Client */
        $client = \App\Models\Client::where('uuid', $request->uuid)->first();

        if (!$client) {
            throw ValidationException::withMessages([
                'uuid' => __('Wrong code.'),
            ]);
        }

        $client->update([
            'api_token' => $client->generateToken(),
        ]);

        return resourceWithAdditional(
            LoginResource::make(
                $client
            )
        );
    }

    public function socialite(Request $request)
    {
        $request->validate([
            'provider'        => 'required',
            'provider_id'     => 'required',
            'email'           => 'nullable',
            'name'            => 'nullable',
            'device_name'     => 'required',
        ]);

        if (!in_array($request->provider, ['apple', 'google', 'facebook',  'github'])) {
            throw ValidationException::withMessages([
                'error' => __('Invalid provider')
            ]);
        }

        $client = app(\App\Actions\Client\SocialiteAction::class)->execute($request);

        if (!$client->fresh()->status) {
            throw ValidationException::withMessages([
                'user' => __('User is inactive.'),
            ]);
        }

        $client->update([
            'api_token' => $client->generateToken(),
        ]);

        return resourceWithAdditional(
            LoginResource::make(
                $client
            )
        );
    }
    public function enterName(Request $request)
    {
        $request->validate([
            'name'    => ['required', new HasTwoWords],
        ]);

        client()->update([
            'name' => $request->name,
        ]);

        return resourceWithAdditional(
            ProfileResource::make(
                client()
            )
        );
    }

    public function logout()
    {
        /** @var \laravel\Sanctum\PersonalAccessToken */
        $token = client()->currentAccessToken();

        $token->delete();

        return emptyResource();
    }

    public function enterNameAndPhoneNumber(Request $request)
    {
        $request->validate([
            'name'          => ['required', new HasTwoWords],
            'country_id'    => ['required', Rule::exists('countries', 'id')->withoutTrashed()],
            'phone_number'  => ['required']
        ]);

        client()->update([
            'name'          => $request->name,
            'country_id'    => $request->country_id,
            'phone_number'  => $request->phone_number
        ]);

        return resourceWithAdditional(
            ProfileResource::make(
                client()
            )
        );
    }

    public function LoginEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email']
        ]);

        /** @var  \App\Models\Client */
        $client = Client::where('email', $request->email)->first();

        if ($client?->country_id == Country::KSA) {
            throw ValidationException::withMessages([
                'country_id' => __('Must Be outside KSA'),
            ]);
        }

        if (!$client->status) {
            throw ValidationException::withMessages([
                'user' => __('User is inactive.'),
            ]);
        }

        if (!$client) {
            $client = Client::create([
                'email'                  => $request->email,
                'registered_using_email' => true
            ]);
        }

        return resourceWithAdditional(
            VerificationCodeResource::make(
                $client->verifiedable()->create()
            )
        );
    }

    public function resend(Request $request)
    {
        $request->validate([
            'phone_number' =>  ['required', 'max:255', 'regex:/^5[0-9]{8}$/'],
        ], [
            'phone_number.regex' => __('It should be 9 digits minimum'),
        ]);

        $client = Client::where('phone_number', $request->phone_number)
            ->where('country_id', Country::KSA)
            ->first();

        if (!$client) {
            throw ValidationException::withMessages([
                'user' => trans('auth.failed'),
            ]);
        }

        if (!$client->status) {
            throw ValidationException::withMessages([
                'user' => __('User is inactive.'),
            ]);
        }

        return resourceWithAdditional(
            VerificationCodeResource::make(
                $client->verifiedable()->create()
            )
        );
    }
}
