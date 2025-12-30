<?php

namespace App\Models;

use App\Traits\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class WalletPackage extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations, SoftDeletes, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public $with = ['media'];

    public $translatable = ['name'];


    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }
}
