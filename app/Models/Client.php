<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\Status;
use App\Services\QR;
use App\Traits\HasUuid;
use App\Traits\CanDelete;
use Flowframe\Trend\Trend;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Flowframe\Trend\TrendValue;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use App\Observers\ClientObserver;
use App\Traits\InteractsWithMedia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Bavix\Wallet\Interfaces\Wallet;
use Bavix\Wallet\Traits\CanConfirm;
use Bavix\Wallet\Traits\HasWallets;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use App\Services\RealtimeDatabaseService;
use App\Traits\CollectsPoints;
use App\Traits\PermissionsTrait;
use App\Traits\TrendIntervalTrait;
use Illuminate\Notifications\Notifiable;
use Bavix\Wallet\Traits\HasWalletFloat;
use Bavix\Wallet\Interfaces\WalletFloat;
use RyanChandler\Comments\Models\Comment;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;
use Dyrynda\Database\Support\CascadeSoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Contracts\Translation\HasLocalePreference;
use ChristianKuri\LaravelFavorite\Traits\Favoriteability;
use Illuminate\Support\Carbon;
use Modules\Point\Models\ClientPoint;
use MongoDB\Laravel\Eloquent\HybridRelations;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

#[ObservedBy([ClientObserver::class])]
class Client extends Authenticatable implements Wallet, WalletFloat, HasMedia, HasLocalePreference, Searchable
{
    use HasApiTokens, HybridRelations, CollectsPoints, HasFactory, InteractsWithMedia, HasWalletFloat, HasWallets, CanConfirm, HasUuid, Notifiable, SoftDeletes, Favoriteability, \Znck\Eloquent\Traits\BelongsToThrough, CascadeSoftDeletes, CanDelete, TrendIntervalTrait;

    public $with = ['media'];

    protected $guarded = ['id', 'code_token', 'image', 'verification_type'];

    protected $casts = ['dob' => 'date'];

    protected $cascadeDeletes = ['fcms', 'alerts'];

    public static $relatedRelations = [
        ['paidBookings' => 'bookings']
    ];

    protected $dates = ['deleted_at'];

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
            'edit',
            'delete',
            'cancel_subscription',
            'change_status',
            'upgrade_package',
            'add_to_wallet',
            'add_to_points',
            'add_days',
            'set_verification',
            'change_shipping_status',
        ];
    }

    /**
     * Get the preferred locale of the entity.
     *
     * @return string|null
     */
    public function preferredLocale()
    {
        return $this->locale ?? app()->getLocale();
    }

    /**
     * Generate auth token.
     *
     * @return string
     */
    public function generateToken(): string
    {
        return $this->createToken('abdo')->plainTextToken;
    }

    public function getSearchResult(): SearchResult
    {
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->name ?? $this->client_random_id,
            route('clients.show', $this->id)
        );
    }

    public static function globalSearch($terms)
    {
        return static::whereAny(['name', 'email', 'client_random_id'], 'LIKE', '%' . $terms . '%')
            ->orWhere('phone_number', 'LIKE',  '%' . ltrim($terms, '0') . '%')
            ->take(10)
            ->get();
    }

    public function deleteLikes()
    {
        defer(function () {
            \App\Models\Like::with('likeable')
                ->where('user_id', $this->id)
                ->chunk(1000, function ($likes) {
                    foreach ($likes as $like) {
                        $like->likeable->unlike($this->id);
                    }
                });
        });
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    public static function dailyTrendCount($start_date = null, $end_date = null)
    {

        $start_date = $start_date ? \Illuminate\Support\Carbon::parse($start_date . ' 00:00:01') : now()->subDays(9);
        $end_date = $end_date ? \Illuminate\Support\Carbon::parse($end_date . ' 23:59:59') : now();

        // Use the trait method to determine the interval
        $per_type = (new static())->getTrendInterval($start_date, $end_date);


        return once(function () use ($start_date, $end_date, $per_type) {
            $query = static::query()->when(request()->filled('country_id') && request('country_id') != 0, fn($q) => $q->where('country_id', request('country_id')));
            $trends = Trend::query($query)
                ->between(
                    start: $start_date,
                    end: $end_date,
                )
                ->interval($per_type)
                ->count();

            return collect($trends)->filter(fn(TrendValue $item) => $item->aggregate != 0)->map(function (TrendValue $item) use ($per_type) {
                $item->date = (new static())->formatDate($item->date, $per_type);
                return $item;
            })->values();
        });
    }
    public static function genderReport(?string $start_date = null, ?string $end_date = null): array
    {
        $query = static::query()->without('media')
            ->select('gender', DB::raw('COUNT(id) as count'))
            ->groupBy('gender');

        if ($start_date) {
            $query->whereDate('created_at', '>=', $start_date);
        }


        if (request()->has('country_id') && request()->get('country_id') != 0) {
            $query->where('country_id', request()->get('country_id'));
        }

        if ($end_date) {
            $query->whereDate('created_at', '<=', $end_date);
        }

        $genders = $query->pluck('count', 'gender')->toArray();

        $total = max(array_sum($genders), 1); // Ensure no division by zero
        return collect(['MALE' => ['name' => 'MALE', 'value' => 1], 'FEMALE' => ['name' => 'FEMALE', 'value' => 2], 'UNKNOWN' => ['name' => 'UNKNOWN', 'value' => 3]])
            ->mapWithKeys(function ($gender) use ($genders, $total) {
                $count = $genders[$gender['value']] ?? 0;
                $percentage = round(($count / $total) * 100, 2);

                return [
                    $gender['value'] => [
                        'name' => __($gender['name']), // Dynamically resolve labels
                        'count' => $count,
                        'percentage' => $percentage,
                    ],
                ];
            })
            ->toArray();
    }

    public static function topCitiesReport($start_date = null, $end_date = null)
    {

        $start_date = $start_date ? \Illuminate\Support\Carbon::parse($start_date . ' 00:00:01') : now()->subDays(9);
        $end_date = $end_date ? \Illuminate\Support\Carbon::parse($end_date . ' 23:59:59') : now();

        return once(function () use ($start_date, $end_date) {


            // Join clients with their default locations
            $topCities = static::leftJoin('locations', 'clients.id', '=', 'locations.client_id')
                ->leftJoin('cities', 'locations.city_id', '=', 'cities.id')
                ->leftJoin('countries', 'cities.country_id', '=', 'countries.id')
                ->where('locations.is_default', true)
                ->when(request()->filled('country_id') && request('country_id') != 0, fn($q) => $q->where('countries.id', request('country_id')))
                ->whereBetween('clients.created_at', [$start_date, $end_date])
                ->groupBy('locations.city_id', 'countries.name', 'cities.name') // Add all non-aggregated columns to GROUP BY
                ->select(
                    // DB::raw("CONCAT(JSON_UNQUOTE(JSON_EXTRACT(countries.name, '$.ar')), ' : ', JSON_UNQUOTE(JSON_EXTRACT(cities.name, '$.ar'))) as name_ar"),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('countries.name as country_name'),
                    DB::raw('cities.name as city_name')
                )
                ->limit(6)
                ->get();
            return $topCities;
        });
    }


    public function FCMBadgeCount()
    {
        return $this->alerts()->whereNull('read_at')->count();
    }

    public function generateQR()
    {
        $qrBase64 = QR::generate(strval($this->client_random_id));

        $this->addMediaFromBase64($qrBase64)
            ->usingFileName('qr.png')
            ->toMediaCollection('qr');

        $filePath = storage_path('app/qr-i/' . uniqid() . '.png');

        $directory = storage_path('app/qr-i');

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        File::put($filePath, base64_decode($qrBase64));

        $image = Image::make($filePath)
            ->invert();

        $this->addMediaFromStream($image->stream())
            ->usingFileName('qr-invert.png')
            ->toMediaCollection('qr-invert');

        unlink($filePath);

        Log::info('QR image Generated');
    }

    /* Specifies the user's FCM token
    *
    * @return array<int,string>
    */
    public function routeNotificationForFcm(): ?array
    {
        return $this->fcms()->get()->pluck('token')->toArray();
    }

    public function totalBalance()
    {
        return once(function () {
            return $this->wallet->balanceFloat;
        });
    }

    public function confirmedWithdrawWallets($price = 1, array $meta = [])
    {
        if ($price <= 0) {
            throw ValidationException::withMessages([
                'wallet'    => __('Invalid Price')
            ]);
        }

        // if ($this->wallet->balanceFloat >= $price) {
        $this->wallet->forceWithdraw(amount: $price * 100, meta: $meta, confirmed: true);
        // }
    }

    public function genderName()
    {
        try {
            return [
                Gender::MALE    => __('Male'),
                Gender::FEMALE  => __('Female'),
            ][$this->gender];
        } catch (\Throwable $th) {
        }
    }

    /**
     * return the qr code image.
     *
     * @return string
     */
    public function qr()
    {
        return optional($this->getMedia('qr')->first())->getFullUrl();
    }

    /**
     * return the qr code image.
     *
     * @return string
     */
    public function qrInvert()
    {
        return optional($this->getMedia('qr-invert')->first())->getFullUrl();
    }

    public function age()
    {
        if (!$this->dob) {
            return '-';
        }

        return now()->diffInYears(Carbon::parse($this->dob));
    }

    public function statusName()
    {
        return [
            Status::ACTIVE => __('Active'),
            Status::INACTIVE => __('Inactive'),
        ][$this->status];
    }

    public function isVerified()
    {
        return $this->user_verified_at ? true : false;
    }

    public function createMessage($content)
    {
        $this->messages()->create([
            'content'   => $content
        ]);
    }

    public function newMediaCollections()
    {
        $this->addMediaCollection('qr')->singleFile();
        $this->addMediaCollection('qr-invert')->singleFile();
    }

    public function phoneNumberWithCountryCode()
    {
        if ($this->phone_number != null) {
            if ($this->country) {
                if ($this->country->phone_code) {
                    return addPlusIfNeeded($this->country->phone_code) . ' ' . $this->phone_number;
                }
                return addPlusIfNeeded(json_decode($this->country->payload)->phone_code) . ' ' . $this->phone_number;
            }
            return $this->phone_number ?? '-';
        }
        return '-';
    }

    /** Scope */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.status', \App\Enums\Status::ACTIVE);
    }

    public function scopeFilter($query)
    {
        return $query->when(
            request()->query('search'),
            fn($query) =>
            $query->whereAny(['name', 'email', 'phone_number'], 'like', '%' . request()->query('search') . '%')
        );
    }


    /**
     * Scope a query to only include users of a given type.
     */
    public function scopeCountryId($query)
    {
        if (request()->get('country_id', 0)) {
            return $query->where('country_id', request()->get('country_id'));
        }

        return $query;
    }


    /** Relations */

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function fcms(): MorphMany
    {
        return $this->morphMany(FCM::class, 'fcmable');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function paidBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->where('status', '<>', \App\Models\Booking::UNPAIED);
    }

    public function verifiedable(): MorphOne
    {
        return $this->morphOne(VerificationCode::class, 'verifiedable');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    // Mongodb relations

    public function assistanceChat()
    {
        return $this->hasOne(\App\Models\Mongodb\Chat::class);
    }

    public function assistanceMessages()
    {
        return $this->hasMany(\App\Models\Mongodb\Message::class);
    }
}
