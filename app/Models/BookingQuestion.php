<?php

namespace App\Models;

use App\Traits\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class BookingQuestion extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    public $with = ['media'];

    protected $guarded = ['id'];

    public $translatable = ['name'];

    protected $table = 'booking_questions';

    protected $fillable = [
        'name',
        'type',
        'value',
        'booking_id',
    ];
}
