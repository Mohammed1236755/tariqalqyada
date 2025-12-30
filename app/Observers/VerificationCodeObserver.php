<?php

namespace App\Observers;

use App\Mail\SendVerificationCodeMail;
use App\Models\VerificationCode;
use App\Services\SMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerificationCodeObserver
{
    /**
     * Handle the VerificationCode "creating" event.
     */
    public function creating(VerificationCode $verificationCode): void
    {
        if (request('phone_number')) {
            $verificationCode->phone_number = request('phone_number');
        }

        if (request('email')) {
            $verificationCode->email = request('email');
        }

        $verificationCode->code = mt_rand(1111, 9999);

        if (!app()->isProduction()) {
            $verificationCode->code = '0000';
        }

        /** Apple Login */

        if (request('phone_number') == '508834607') {
            $verificationCode->code = '1234';
        }
    }

    public function created(VerificationCode $verificationCode): void
    {
        if (request('phone_number') and app()->isProduction()) {
            SMS::send(request()->phone_number, __('Your Verification code is :code.', ['code' => $verificationCode->code]));
        }
    }
}
