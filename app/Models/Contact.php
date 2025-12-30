<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\ContactObserver;


#[ObservedBy([ContactObserver::class])]
class Contact extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public function phoneNumberWithCountryKey()
    {
        return addPlusIfNeeded($this->country->payload()->phone_code) . $this->phone_number;
    }

    /** Realtions */

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'delete',
        ];
    }
}
