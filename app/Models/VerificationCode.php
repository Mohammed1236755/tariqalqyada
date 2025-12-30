<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use App\Observers\VerificationCodeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[ObservedBy(VerificationCodeObserver::class)]
class VerificationCode extends Model
{
    use HasFactory, Prunable, SoftDeletes, HasUuid;

    protected $guarded = ['id'];

    /** Realtions */

    public function verifiedable() : MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the prunable model query.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function prunable()
    {
        return static::where('created_at', '<=', now()->subMinutes(30));
    }
}
