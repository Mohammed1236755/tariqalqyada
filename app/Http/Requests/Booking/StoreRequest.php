<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'booking_id'    => ['required', 'numeric', Rule::exists('bookings', 'id')->withoutTrashed()],
            'coupon_id'     => ['sometimes', 'required', Rule::exists('coupons', 'id')],
            'payed_by'      => ['required'],
            'receipt'       => ['required_if:payed_by,bank_transfer', 'image', 'max:10240'],
        ];
    }

    /**
     * Custom error messages for validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'receipt.required_if' => __("Please attach the transfer receipt."),
            'receipt.image'       => __("The transfer receipt must be an image."),
            'receipt.max'         => __("The transfer receipt must not exceed 10240 kilobytes."),
        ];
    }
}
