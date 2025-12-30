<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Resources\Service\GeneralResource as ServiceResource;
use App\Http\Resources\Service\SimpleResource as ServiceSimpleResource;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:services,service-questions,service-times,bookings')->only(['index', 'show']);
    }

    public function index()
    {
        return collectionWithAdditional(
            ServiceSimpleResource::collection(
                \App\Models\Service::select(['id', 'name', 'svg_icon', 'short_description' , 'price'])
                    ->active()
                    ->filter()
                    ->when(!request()->query('sort'), function ($query) {
                        $query->orderBy('order');
                    })
                    ->paginate()
                    ->withQueryString()
            )
        );
    }


    public function show(Service $service)
    {
        return resourceWithAdditional(
            ServiceResource::make(
                $service->load('questions', 'paidBookings', 'times')->loadCount('paidBookings')
            )
        );
    }

    public function getAvailableTimes(Request $request, Service $service)
    {
        $request->validate([
            'date'       => ['required', 'date'],
            'to_date'    => ['sometimes', 'required', 'date'],
        ]);

        return [
            'data'  =>  $service->availableTimes($request->date, $request->to_date),
            'message'   => '',
            'status'    => true
        ];
    }
}
