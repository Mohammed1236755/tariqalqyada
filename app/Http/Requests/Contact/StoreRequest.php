<?php

namespace App\Http\Requests\Contact;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name'         => ['required', 'required', 'min:3', 'max:255'],
            'phone_number' => ['required'],
            'country_id'   => ['required'],
            'message'      => ['required', 'max:1000'],
            'email'        => ['nullable', 'email'],
            'section_id'   => ['required', Rule::exists('sections', 'id')->withoutTrashed()],
        ];
    }
}
