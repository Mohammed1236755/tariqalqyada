<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceCategory\HomeResource;
use Modules\Banner\Transformers\BannerResource;

class HomeController extends Controller
{
    public const HOME_PAGINATION = 5;

    public function __construct()
    {
        $this->middleware('cache.response:services,service_categories,banners');
    }

    public function __invoke()
    {
        return customResource([

            'service_category' => HomeResource::collection(
                \App\Models\ServiceCategory::active()
                    ->take(2)
                    ->orderBy('order')
                    ->with(['services' => function ($query) {
                        $query->active()
                            ->take(static::HOME_PAGINATION);
                    }])
                    ->get()
            ),
            'banners' => BannerResource::collection(
                \Modules\Banner\Models\Banner::active()
                    ->has('media')
                    ->orderBy('order')
                    ->get()
            ),

        ]);
    }
}
