<?php

namespace Modules\Onboarding\Models;

use App\Traits\ClearsResponseCache;
use App\Traits\InteractsWithMedia;
use App\Traits\SortableTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Onboarding\Database\Factories\OnboardingFactory;
use Spatie\EloquentSortable\Sortable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Onboarding extends Model implements HasMedia, Sortable
{
    use HasFactory, SoftDeletes, HasTranslations, InteractsWithMedia, SortableTrait, ClearsResponseCache, \App\Traits\PermissionsTrait;

    public $translatable = ['description'];

    public $with = ['media'];

    protected $guarded = ['id', 'image'];

    public static $CACHE_TAGS = ['onboardings'];

    protected static function newFactory(): OnboardingFactory
    {
        return OnboardingFactory::new();
    }

    /** Scopes */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }
}
