<?php

namespace App\Models;

use App\Traits\CanDelete;
use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTime extends Model
{
    use HasFactory, CanDelete, ClearsResponseCache;

    protected $guarded = ['id'];

    public static $CACHE_TAGS = ['service-times'];

    public static $relatedRelations = [];

    protected $fillable = [
        'service_id',
        'specific_date',
        'day_of_week',
        'available_from',
        'available_to',
    ];


    public static function booted()
    {
        static::created(function ($model) {
            forgetCacheForService();
        });

        static::updated(function ($model) {
            forgetCacheForService();
        });

        static::deleted(function ($model) {
            forgetCacheForService();
        });
    }

    /**
     * Get the service that owns the price.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
