<?php

namespace App\Http\Requests\Client;

use App\Rules\HasTwoWords;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return client();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name'         => ['sometimes', 'required', 'min:3', 'max:255', new HasTwoWords],
            'email'        => ['nullable', 'email', Rule::unique('clients')->withoutTrashed()->ignore(optional(client())->id)],
            'gender'       => ['sometimes', 'required', 'numeric', 'between:1,2'],
            'dob'          => ['sometimes', 'required', 'date'],
            'phone_number' => ['required_with:country_id', Rule::unique('clients')->withoutTrashed()->ignore(optional(client())->id)],
            'image'        => ['sometimes', 'required', 'image', 'max:10240'],
            'country_id'   => ['required_with:phone_number', Rule::exists('countries', 'id')->withoutTrashed()],
        ];
    }
}
