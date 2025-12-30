<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use App\Http\Resources\Country\GeneralResource as CountryResource;
use App\Http\Resources\City\GeneralResource as CityResource;

class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:countries,cities,globalization-settings');
    }

    public function index()
    {
        return collectionWithAdditional(
            CountryResource::collection(
                \App\Models\Country::select([
                    'id',
                    'name',
                    'payload'
                ])
                    ->whereIntegerInRaw('id', globalizationSettings()->countries)
                    ->when(!request()->with_saudi, function ($query) {
                        return $query->where('id', '<>', \App\Models\Country::KSA);
                    })
                    ->latest()
                    ->get()
            )
        );
    }

    public function cities(Country $country)
    {
        return collectionWithAdditional(
            CityResource::collection(
                $country
                    ->cities()
                    ->select(['id', 'name'])
                    ->when($country == Country::KSA, function ($query) {
                        $query->orderBy('order');
                    })
                    ->orderBy('order')
                    ->get()
            )
        );
    }
}
