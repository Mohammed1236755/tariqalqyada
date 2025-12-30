<?php

namespace Modules\Banner\Models;

use App\Traits\ClearsResponseCache;
use App\Traits\InteractsWithMedia;
use App\Traits\SortableTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\EloquentSortable\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Banner\Database\Factories\BannerFactory;


class Banner extends Model implements HasMedia, Sortable
{
    use HasFactory, SoftDeletes, InteractsWithMedia, SortableTrait, ClearsResponseCache, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public static $CACHE_TAGS = ['banners'];

    public $with = ['media'];

    /** Set Factory */

    protected static function newFactory(): BannerFactory
    {
        return BannerFactory::new();
    }

    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }
}
