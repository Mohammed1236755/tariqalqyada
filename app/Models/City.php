<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class City extends Model
{
    use SoftDeletes, HasFactory, ClearsResponseCache, HasTranslations, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public const CAPITAL = '3';

    public static $CACHE_TAGS = ['cities'];

    public $translatable = ['name'];

    /** Relations */

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
