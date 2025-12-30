<?php

namespace App\Http\Resources\Onboarding;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property \App\Models\Onboarding $resource
 */
class GeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            /** 
             * @var int
             * 
             * @example 1 
             * 
             * */
            'id'           => $this->id,

            /** 
             * @var string description of the Onboarding image.
             *  
             * @example Hello my name is Abdullah Najjar.
             */
            'description'   => $this->description,

            /** 
             * @var string image url of the Onboarding.
             * 
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             * 
             * */
            'image'         => $this->image(),

            /** 
             * @var string thumbnail url of the Onboarding.
             * 
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             * */
            'thumbnail'     => $this->thumbnail()
        ];
    }
}
