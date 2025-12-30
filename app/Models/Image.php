<?php

namespace App\Models;

use App\Traits\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Image extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
}
