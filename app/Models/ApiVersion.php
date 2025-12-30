<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\ClearsResponseCache;

class ApiVersion extends Model
{ 
    use SoftDeletes, \App\Traits\PermissionsTrait, ClearsResponseCache;

    protected $guarded = [];

    public static $CACHE_TAGS = ['api-version'];
}
