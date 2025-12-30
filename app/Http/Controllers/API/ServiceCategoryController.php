<?php

namespace App\Http\Controllers\API;

use App\Models\ServiceCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\Service\SimpleResource as ServiceResource;
use App\Http\Resources\ServiceCategory\GeneralResource as CategoryResource;

class ServiceCategoryController extends Controller
{
    public function __construct()
    {
        if (request()->header('Authorization')) {
            $this->middleware('auth:sanctum')->only(['services']);
        }

        $this->middleware('cache.response:service_categories')->only(['index']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return collectionWithAdditional(
            CategoryResource::collection(
                ServiceCategory::active()
                    ->orderBy('order')
                    ->paginate()
            )
        );
    }

    public function services(ServiceCategory $serviceCategory)
    {

        return collectionWithAdditional(
            ServiceResource::collection(
                $serviceCategory
                    ->services()
                    // ->published()
                    ->filter()
                    ->paginate()
                    ->withQueryString()
            )
        );
    }

}
