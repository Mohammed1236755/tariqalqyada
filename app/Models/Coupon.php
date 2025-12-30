<?php

namespace App\Models;

use App\Traits\CanDelete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    use HasFactory, CanDelete, \App\Traits\PermissionsTrait;

    protected $guarded = [];

    public const RATE = '1';
    public const FIXED_AMOUNT = '2';

    protected $casts = [
        'expire_date'   => 'date'
    ];

    public static $relatedRelations = [
        ['paidBookings' => 'bookings']
    ];

    /** Methods */

    public static function verify(?Coupon $coupon, $client = null)
    {
        if (!$client) {
            $client = client();
        }
        if (!$coupon) {
            throw ValidationException::withMessages([
                'code' => __('Invalid coupon.'),
            ]);
        }

        if ($coupon->counter >= $coupon->total_number_of_times_of_use) {

            throw ValidationException::withMessages([
                'code' => __('Invalid coupon.'),
            ]);
        }

        if ($client->bookings()->whereNotIn('status', [\App\Models\Booking::UNPAIED, \App\Models\Booking::CANCELED])->where('coupon_id', $coupon->id)->count() >= $coupon->total_number_of_times_of_use_for_one_customer) {

            throw ValidationException::withMessages([
                'code' => __('Invalid coupon.'),
            ]);
        }

        // :TODO more validation about numbers
        if (Carbon::parse($coupon->expire_date)->lt(now())) {

            throw ValidationException::withMessages([
                'code' => __('Invalid coupon.'),
            ]);
        }
    }

    public function typeText()
    {
        return [
            static::RATE            => __('Rate'),
            static::FIXED_AMOUNT    => __('Fixed Amount')
        ][$this->type];
    }

    /** Scopes */
    public function scopeActive($query)
    {
        return $query;
    }

    /** Relations */

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function paidBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->where('status', '<>', \App\Models\Booking::UNPAIED);
    }
}
