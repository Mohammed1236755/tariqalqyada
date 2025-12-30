<?php

namespace App\Http\Resources\About;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Association\GeneralResource as AssociationResource;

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
            'id'            => $this->id,

            /** 
             * @var string title.
             *  
             * @example Abdullah.
             */
            'name'          => $this->name,


            /** 
             * @var string title.
             *  
             * @example Abdullah.
             */
            'content'          => $this->content,

            /** 
             * @var string 
             *  
             * @example https://ittihad.app/webview/informs/1/inform?lang=en
             */
            'webview'     => route('abouts.webview', $this->id),
            /** 
             * @var string
             *  
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             */
            'image'         => $this->image(),

            /** 
             * @var string
             *  
             * @example https://fastly.picsum.photos/id/675/200/300.jpg?hmac=c2gHO4_1hIFBRijtOhz09icBTxsdGCsMSYSs2XIDdAk
             */
            'thumbnail'     => $this->thumbnail(),
        ];
    }
}
