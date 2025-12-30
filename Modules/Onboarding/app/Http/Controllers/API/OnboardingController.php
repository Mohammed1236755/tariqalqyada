<?php

namespace Modules\Onboarding\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Modules\Onboarding\Transformers\OnboardingResource;

class OnboardingController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:onboardings');
    }

    /**
     * Index.
     * 
     * @unauthenticated
     * 
     * @return array{data: OnboardingResource[]}
     *  
     */
    public function __invoke()
    {
        return collectionWithAdditional(
            OnboardingResource::collection(
                \Modules\Onboarding\Models\Onboarding::active()
                    ->has('media')
                    ->orderBy('order')
                    ->get()
            )
        );
    }
}
