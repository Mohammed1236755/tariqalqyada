<?php

namespace App\Models;

use App\Traits\CanDelete;
use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, HasTranslations, CanDelete, \App\Traits\PermissionsTrait,ClearsResponseCache;

    public $translatable = ['custom_name'];

    public static $CACHE_TAGS = ['roles'];

    public static $relatedRelations = ['users'];
    /** Scope */
}
