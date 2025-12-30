<?php

namespace Modules\Banner\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Modules\Banner\Transformers\BannerResource;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:banners');
    }

    /**
     * Index.
     * 
     * @unauthenticated
     * 
     * @return array{data: BannerResource[]}
     *  
     */
    public function __invoke()
    {
        return collectionWithAdditional(
            BannerResource::collection(
                \Modules\Banner\Models\Banner::active()
                    ->has('media')
                    ->orderBy('order')
                    ->get()
            )
        );
    }
}
