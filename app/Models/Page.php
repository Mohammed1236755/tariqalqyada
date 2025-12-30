<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasFactory, SoftDeletes, HasTranslations, ClearsResponseCache,\App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public $translatable = ['name', 'content'];

    public static $CACHE_TAGS = ['pages'];

    public const GENERAL = '1';

    public const MATJAR = '2';

    public const MEMBERSHIPS = '3';

    public const SERVICES = '4';

    public const PRIVACY_AND_POLICY = '5';

    public const TERMS_AND_CONDITIONS = '6';


    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'edit',
            'delete',
        ];
    }
}
