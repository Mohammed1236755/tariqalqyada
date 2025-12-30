<?php

namespace App\Models;

use App\Traits\ClearsResponseCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServiceQuestion extends Model
{
    use HasFactory, HasTranslations, ClearsResponseCache;

    protected $guarded = ['id'];

    public $translatable = ['name'];

    public static $CACHE_TAGS = ['service-questions'];

    protected $table = 'service_questions';

    protected $fillable = [
        'name',
        'type',
        'service_id',
    ];
}
