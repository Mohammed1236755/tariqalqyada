<?php

namespace Modules\Banner\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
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
            'id'          => $this->id,
            /** 
             * @var string
             *  
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             */
            'url'         => $this->url,
            /** 
             * @var string
             *  
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             */
            'image'       => $this->image(),
            /** 
             * @var string
             *  
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             */
            'thumbnail'   => $this->thumbnail(),
        ];
    }
}
