<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\GeneralResource as ContactResource;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        return resourceWithAdditional(
            ContactResource::make(
                \App\Models\Contact::create(
                    $request->validate([
                        'phone_number' => ['required'],
                        'name'         => ['required'],
                        'email'        => ['nullable'],
                        'section_id'   => ['required', Rule::exists('sections', 'id')->withoutTrashed()],
                        'country_id'   => ['required', Rule::exists('countries', 'id')->withoutTrashed()],
                        'message'      => ['required'],
                    ])
                )
            )
        );
    }
}
