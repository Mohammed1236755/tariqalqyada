<?php

namespace App\Traits;

use App\Models\Like;
use Conner\Likeable\Likeable as MainLikeable;

trait Likeable
{
    use MainLikeable;

    /**
     * Collection of the likes on this record
     * @access private
     */
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
