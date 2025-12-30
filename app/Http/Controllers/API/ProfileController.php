<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Response\HttpResponse;
use Illuminate\Validation\Rule;
use App\Http\Resources\Client\ProfileResource;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Client\UpdateProfileRequest;
use App\Models\Client;
use App\Models\VerificationCode;
use App\Rules\SamePassword;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function showProfile()
    {
        return resourceWithAdditional(
            ProfileResource::make(client())
        );
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password'  => ['required', new SamePassword],
            'password'      => ['required', 'max:255', Password::defaults()->min(6), 'confirmed']
        ]);

        client()->update([
            'password'  => bcrypt($request->password)
        ]);

        return emptyResource();
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        app(\App\Actions\Client\UpdateProfileAction::class)
            ->execute($request, client());

        if ($request->hasFile('image')) {
            client()->addMediaFromRequest('image')->toMediaCollection('main');
        }

        HttpResponse::$message = __('Profile Updated.');

        return resourceWithAdditional(
            ProfileResource::make(
                client()
            )
        );
    }

    public function profileConfirmation(Request $request)
    {
        $request->validate([
            'code_token'  => ['required', Rule::exists('verification_codes', 'uuid')->withoutTrashed()],
            'code'        => ['required'],
        ]);

        $verificationCode = VerificationCode::findByUuid($request->code_token);

        if (!$verificationCode || $verificationCode->code != $request->code) {
            throw ValidationException::withMessages([
                'code' => __('Wrong code.'),
            ]);
        }

        HttpResponse::$message = __('Updated Successfully');

        if ($verificationCode->email) {
            client()->update([
                'email'     => $verificationCode->email,

                'registered_using_phone_number' => false,
                'registered_using_email'        => true
            ]);
        }

        if ($verificationCode->phone_number) {
            client()->update([
                'phone_number' => $verificationCode->phone_number,
                'country_id'   => json_decode($verificationCode->meta)?->country_id ?? client()->country_id,

                'registered_using_phone_number' => true,
                'registered_using_email'        => false
            ]);
        }

        $verificationCode->delete();

        return resourceWithAdditional(ProfileResource::make(client()));
    }

    /**
     * @deprecated 1.2
     *
     * @param Request $request
     * @return ProfileResource
     */
    public function changePhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number'   => ['required', Rule::unique('clients')->withoutTrashed()->ignore(optional(client())->id)],
            'code_token'     => ['required', Rule::exists('verification_codes', 'uuid')->withoutTrashed()],
            'code'           => ['required'],
        ]);

        $verificationCode = VerificationCode::findByUuid($request->code_token);

        if (!$verificationCode || $verificationCode->code != $request->code) {
            throw ValidationException::withMessages([
                'code' => __('Wrong code.'),
            ]);
        }

        if ($verificationCode->phone_number != $request->phone_number) {
            throw ValidationException::withMessages([
                'code' => __('Error'),
            ]);
        }

        $verificationCode->delete();

        HttpResponse::$message = __('Phone Number Has Been Changed Successfully.');

        client()->update([
            'phone_number'     => $request->phone_number,
        ]);

        return resourceWithAdditional(ProfileResource::make(client()));
    }

    public function deleteAccount()
    {
        if (!client()->canDelete()) {
            throw ValidationException::withMessages([
                'client' => __('Sorry, you cannot delete your account. Please contact technical support'),
            ]);
        }

        client()->delete();

        return emptyResource();
    }

    public function couldDeleteAcount()
    {
        return customResource([
            'could_delete' => client()->canDelete()
        ]);
    }
}
