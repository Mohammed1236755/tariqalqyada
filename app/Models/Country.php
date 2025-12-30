<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory, SoftDeletes, HasTranslations, ClearsResponseCache,\App\Traits\PermissionsTrait;

    protected $guarded = [];

    public $translatable = ['name'];

    public const KSA = '1';

    public static $CACHE_TAGS = ['countries'];

    public function payload()
    {
        return once(function () {
            return json_decode($this->payload);
        });
    }

    /** Methods */

    public function flagImage()
    {
        return "https://flagpedia.net/data/flags/h120/" . str($this->payload()->iso2)->lower() . ".webp";
    }

    public function phoneCode()
    {
       return addPlusIfNeeded($this->payload()->phone_code);
    }

    public function iso2()
    {
        return $this->payload()->iso2;
    }

    /** Relations */

    public function data(): HasMany
    {
        return $this->hasMany(SubscriptionData::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
