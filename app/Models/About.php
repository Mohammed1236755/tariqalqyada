<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use App\Traits\InteractsWithMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\EloquentSortable\Sortable;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\SortableTrait as SortableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class About extends Model implements HasMedia, Sortable
{
    use HasFactory, SoftDeletes, HasTranslations, SortableTrait, InteractsWithMedia, ClearsResponseCache, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public $translatable = ['name', 'content'];

    public static $CACHE_TAGS = ['abouts'];

    public $with = ['media'];

    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }
}
