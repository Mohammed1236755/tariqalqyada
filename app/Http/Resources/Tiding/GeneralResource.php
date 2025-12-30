<?php

namespace App\Http\Resources\Tiding;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'id'          => $this->id,

            /** 
             * @var string title of the Tiding.
             *  
             * @example Shopping.
             */
            'title'       => $this->title,

            /** 
             * @var string description of the Tiding.
             *  
             * @example Hello my name is Abdullah Najjar.
             */
            'description' => $this->description,

            /** 
             * @var string details of the Tiding. (ps : description might has html pure tags)
             *  
             * @example hello my name is Abdulla...
             */
            'details'     => $this->details,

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

            /** 
             * @var string 
             *  
             * @example https://ittihad.app/webview/informs/1/inform?lang=en
             */
            'webview'     => route('tidings.webview', $this->id),

            /** 
             * @var string 
             *  
             * @example 2012-01-23 15:13
             */
            'created_at'  => Carbon::parse($this->created_at)->locale(app()->getLocale())->inApplicationTimezone()->translatedFormat('Y-m-d H:i'),

            /** 
             * @var string
             *  
             * @example 1 year ago.
             */
            'since'       => Carbon::parse($this->created_at)->locale(app()->getLocale())->diffForHumans(),
        ];
    }
}
