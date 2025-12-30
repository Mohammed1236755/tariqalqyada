<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\City\GeneralResource as CityResource;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:cities');
    }

    public function index()
    {
        return collectionWithAdditional(
            CityResource::collection(
                getKsaCities()
            )
        );
    }
}
