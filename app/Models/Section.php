<?php

namespace App\Models;

use App\Traits\CanDelete;
use App\Traits\ClearsResponseCache;
use Spatie\EloquentSortable\Sortable;
use App\Traits\SortableTrait as SortableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Section extends Model implements Sortable
{
    use HasFactory, SoftDeletes, HasTranslations, SortableTrait, CanDelete, ClearsResponseCache, \App\Traits\PermissionsTrait;

    protected $guarded = [];

    public $translatable = ['name'];

    public static $relatedRelations = ['contacts'];

    public static $CACHE_TAGS = ['sections'];

    public static $LARAVEL_CACHE_KEY = 'all_sections';

    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }

    /** Relations */

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
