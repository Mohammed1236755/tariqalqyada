<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use Spatie\EloquentSortable\Sortable;
use App\Traits\SortableTrait as SortableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class ServiceCategory extends Model implements Sortable
{
    use HasFactory, SoftDeletes, HasTranslations, SortableTrait, ClearsResponseCache, \App\Traits\PermissionsTrait;

    public $translatable = ['name'];

    protected $guarded = [];

    public static $CACHE_TAGS = ['service_categories'];

    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }

    /** Relations */

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class , 'category_service');
    }
}
