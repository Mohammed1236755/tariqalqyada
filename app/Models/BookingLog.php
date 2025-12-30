<?php

namespace App\Models;

use App\Traits\PaymentForModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingLog extends Model
{
    use HasFactory, PaymentForModel;

    protected $guarded = ['id'];

    protected $table = 'booking_logs';

    protected $fillable = [
        'arrived_status',
        'booking_id',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
