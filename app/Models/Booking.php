<?php

namespace App\Models;

use App\Notifications\NewBooking;
use App\Observers\BookingObserver;
use App\Traits\HasUuid;
use App\Traits\InteractsWithMedia;
use App\Traits\PaymentForModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\QR;
use App\Traits\ClearsResponseCache;
use App\Traits\TrendIntervalTrait;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

#[ObservedBy([BookingObserver::class])]
class Booking extends Model implements HasMedia, Searchable
{
    use HasFactory, SoftDeletes, HasUuid, Prunable, InteractsWithMedia, PaymentForModel, \Staudenmeir\EloquentJsonRelations\HasJsonRelationships, ClearsResponseCache, TrendIntervalTrait, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public $translatable = [];

    public static $CACHE_TAGS = ['bookings'];

    public $with = ['media'];

    protected $casts = [
        'created_at'    => 'datetime',
    ];

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
            'edit',
            'delete',
            'calender',
            'arrived',
            'logs',
            'change_shipping_status',
            'accept_bank_transfer',
        ];
    }

    /** Scopes */
    public function scopePayedOrView($query)
    {
        return $query->where(function ($query) {
            return $query
                ->where('status', static::ACTIVE)
                ->orWhere('status', static::REVIEW);
        });
    }

    /**
     * Scope a query to only include users of a given type.
     */
    public function scopeCountryId($query)
    {
        if (request()->get('country_id', 0)) {
            return $query->whereHas('client', fn($q) => $q->where('country_id', request()->get('country_id')));
        }

        return $query;
    }


    /** Methods */

    public function getSearchResult(): SearchResult
    {
        return new \Spatie\Searchable\SearchResult(
            $this,
            $this->number(),
            route('bookings.show', $this->id)
        );
    }

    public static function globalSearch($terms)
    {
        return static::where('id', intval(ltrim($terms, '#')))->get();
    }

    public function discountValueNumber()
    {
        return once(function () {
            if (!$this->coupon) {
                return 0;
            }

            $this->load('coupon');

            if ($this->coupon->type == \App\Models\Coupon::FIXED_AMOUNT) {
                return $this->coupon->value;
            }

            if ($this->coupon->type == \App\Models\Coupon::RATE) {
                return  $this->priceWithOutTax() * ($this->coupon->value / 100);
            }
        });
    }

    public function discountValue()
    {
        return once(function () {
            if (!$this->coupon) {
                return 0;
            }

            $this->load('coupon');

            if ($this->coupon->type == \App\Models\Coupon::FIXED_AMOUNT) {
                return $this->coupon->value;
            }

            if ($this->coupon->type == \App\Models\Coupon::RATE) {


                return  to_fixed($this->priceWithOutTax() * ($this->coupon->value / 100));
            }
        });
    }

    public static function bookingsAmount($start_date, $end_date)
    {
        return static::when($start_date, function ($query) use ($start_date) {
            $query->whereDate('created_at', '>=', Carbon::parse($start_date));
        })
            ->when($end_date, function ($query) use ($end_date) {
                $query->whereDate('created_at', '<=', Carbon::parse($end_date));
            })
            ->CountryId()
            ->without('media')
            ->whereNotIn('status', [static::CANCELED, static::REVIEW, static::DECLINED, static::UNPAIED])
            ->sum('price');
    }

    public static function bookingsCouponAmount($start_date, $end_date)
    {
        return static::when($start_date, function ($query) use ($start_date) {
            $query->whereDate('created_at', '>=', Carbon::parse($start_date));
        })
            ->when($end_date, function ($query) use ($end_date) {
                $query->whereDate('created_at', '<=', Carbon::parse($end_date));
            })
            ->CountryId()
            ->without('media')
            ->whereNotIn('status', [static::CANCELED, static::REVIEW, static::DECLINED, static::UNPAIED])
            ->sum('coupon_value');
    }

    public static function bookingsTaxAmount($start_date, $end_date)
    {
        $query = static::whereNotNull('tax')->where('tax', '>', 0)->whereNotNull('payment_method')
            ->whereNotIn('status', [static::CANCELED, static::REVIEW, static::DECLINED, static::UNPAIED])
            ->when($start_date, function ($query) use ($start_date) {
                $query->whereDate('created_at', '>=', Carbon::parse($start_date));
            })
            ->CountryId()
            ->without('media')
            ->when($end_date, function ($query) use ($end_date) {
                $query->whereDate('created_at', '<=', Carbon::parse($end_date));
            });

        $taxTotal = $query->sum('tax');

        if (!$taxTotal) {
            return 0;
        }

        $count = $query->count();

        $taxAvarage = $taxTotal / $count;

        $priceTotal = $query->sum('price');

        return abs($priceTotal * ($taxAvarage / 100));
    }

    public function totalDemandNumber()
    {
        return once(function () {
            return $this->priceWithOutTax() + $this->taxValue() - $this->discountValueNumber();
        });
    }

    public function totalDemand()
    {
        return to_fixed($this->totalDemandNumber());
    }

    public function priceWithOutTax()
    {
        if ($this->tax_on_merchant) {
            return abs($this->price  - $this->taxValue());
        }

        return $this->price;
    }

    public function taxValue()
    {
        return taxValue($this->price, $this->tax_on_merchant, $this->tax);
    }

    public function notifyDashboard()
    {
        return notifiyAllUsers(new NewBooking($this, $this->notificationText(), $this->notificationIcon()));
    }

    public function notificationIcon()
    {
        if ($this->isBankTransfer()) {
            return "icon-bank";
        }
        return "icon-card";
    }

    public function notificationText()
    {
        if ($this->isBankTransfer()) {
            return __(key: 'New Booking From :name In the amount of :amount SAR Bank Transfer', replace: ['name' => $this->client->name, 'amount' => $this->totalDemand()], locale: 'ar');
        }
        return __(key: 'New Booking From :name In the amount of :amount SAR', replace: ['name' => $this->client->name, 'amount' => $this->totalDemand()], locale: 'ar');
    }

    public static function arrivedStatusCount($status)
    {
        return static::where('arrived_status', $status)->whereNotIn('status', [static::UNPAIED, static::CANCELED])->count();
    }

    public function generateQR()
    {
        $qrBase64 = QR::generate(strval($this->uuid));

        $this->addMediaFromBase64($qrBase64)
            ->usingFileName('qr.png')
            ->toMediaCollection('qr', 'public'); // حدد القرص هنا بشكل صريح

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
            ->toMediaCollection('qr-invert', 'public'); // حدد القرص هنا بشكل صريح

        unlink($filePath);

        Log::info('Booking QR image Generated');
    }

    public static function TrendCount($start_date = null, $end_date = null, $arrived_status = null)
    {

        $start_date = $start_date ? \Illuminate\Support\Carbon::parse($start_date . ' 00:00:01') : now()->subDays(9);
        $end_date = $end_date ? \Illuminate\Support\Carbon::parse($end_date . ' 23:59:59') : now();

        // Use the trait method to determine the interval
        $per_type = (new static())->getTrendInterval($start_date, $end_date);

        return once(function () use ($start_date, $end_date, $per_type, $arrived_status) {
            $trends = Trend::query(static::query()->CountryId()->without('media')->where(function ($query) {
                return $query
                    ->where('status', static::ACTIVE)
                    ->orWhere('status', static::REVIEW);
            })->where(function ($query) use ($arrived_status) {
                if ($arrived_status) {
                    return $query
                        ->where('arrived_status', $arrived_status);
                }
            }))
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

    public static function TrendTotalPrices($start_date = null, $end_date = null)
    {

        $start_date = $start_date ? \Illuminate\Support\Carbon::parse($start_date . ' 00:00:01') : now()->subDays(9);
        $end_date = $end_date ? \Illuminate\Support\Carbon::parse($end_date . ' 23:59:59') : now();

        // Use the trait method to determine the interval
        $per_type = (new static())->getTrendInterval($start_date, $end_date);

        return once(function () use ($start_date, $end_date, $per_type) {
            $trends = Trend::query(static::query()->CountryId()->without('media')->whereNotIn('status', [static::DECLINED, static::UNPAIED, static::CANCELED]))
                ->between(
                    start: $start_date,
                    end: $end_date,
                )
                ->interval($per_type)
                ->sum('price');


            $formattedTrends = collect($trends)
                ->filter(fn(TrendValue $item) => $item->aggregate != 0)
                ->map(fn(TrendValue $item) => $item)
                ->values();

            // Handle single trend case
            if ($formattedTrends->count() === 1) {
                $formattedTrends = static::addPreviousAndNextTrend(
                    $formattedTrends->first(),
                    $start_date,
                    $end_date,
                    $per_type
                );
            }

            $formattedTrends = collect($formattedTrends)
                ->map(fn($item) => tap($item, fn($item) => $item->date = (new static())->formatDate($item->date, $per_type)))
                ->values();


            return $formattedTrends;
        });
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

    public function notifyAboutChangingStatus()
    {
        $this->client->alerts()->create([
            'title'   => app(\App\Settings\ApplicationSettings::class)->app_name,
            'content' => __(key: 'Your Booking :number Status Has Changed To :status', replace: ['number' => $this->number(), 'status' => $this->arrivedStatusName($this->client->locale)], locale: $this->client->locale),
            'model'   => 'booking',
            'model_id' => $this->id,
        ]);
    }

    /**
     * Get Original receipt.
     */
    public function number()
    {
        return generateNumberWithHash($this->id);
    }

    public function newMediaCollections()
    {
        $this->addMediaCollection('receipt')->singleFile();
    }

    /** Relations */
    public function receipt()
    {
        return optional($this->getMedia('receipt')->first())->getFullUrl();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function questions()
    {
        return $this->hasMany(BookingQuestion::class);
    }

    public function logs()
    {
        return $this->hasMany(BookingLog::class);
    }

    public function getQuestionsWithoutDateInputs()
    {
        return $this->questions()
            ->whereNotIn('type', ['date_range', 'time_select'])
            ->get();
    }

    public function getQuestionsDateInputs()
    {
        return $this->questions()
            ->whereIn('type', ['date_range', 'time_select'])
            ->get();
    }

    public function hasDateInputQuestions(): bool
    {
        return $this->questions()
            ->whereIn('type', ['date_range', 'time_select'])
            ->exists();
    }

    /**
     * Get the prunable model query.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function prunable()
    {
        return static::where('created_at', '<=', now()->week())
            ->where('status', static::UNPAIED);
    }
}
