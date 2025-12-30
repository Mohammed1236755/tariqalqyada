<?php

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CanDelete;
use Spatie\EloquentSortable\Sortable;
use App\Traits\SortableTrait as SortableTrait;
use App\Traits\InteractsWithMedia;
use App\Traits\ClearsResponseCache;
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Service extends Model implements HasMedia, Sortable
{
    use HasFactory, SoftDeletes, HasTranslations, InteractsWithMedia, SortableTrait, CanDelete, ClearsResponseCache, \App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public $translatable = ['name', 'description', 'short_description'];

    public static $CACHE_TAGS = ['services'];

    public static $relatedRelations = [
        ['paidBookings' => 'bookings']
    ];

    public $with = ['media'];

    protected $fillable = [
        'name',
        'description',
        'short_description',
        'visible',
        'has_time_options',
        'price',
        'order',
        'schedule_type',
        'time_type',
        'svg_icon',
        'total_number_of_times_of_booking',
        'number_of_can_booking',
        'period_time',
        'payment_methods',
    ];

    /** type */

    public const HOUR = 'hour';

    public const DAYS = 'days';

    public const OPEN = 'open';

    public const SPECIFIC_PERIOd = 'specific_period';

    /** Scopes */

    public function scopeActive($query)
    {
        return $query->where($this->getTable() . '.visible', \App\Enums\Status::ACTIVE);
    }

    /** Mutators */

    protected function paymentMethods(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if ($value) {
                    return json_decode($value, true);
                }
                return [];
            },
            set: function ($value) {
                if (is_array($value)) {
                    return json_encode($value);
                }
            },
        );
    }

    public function getSvgIconUrl()
    {
        if (!$this->svg_icon) {
            return url('/dashboard_assets/assets/images/svg-icon/SVG/png/info-circle-linear-inv.svg');
        }

        if (is_numeric($this->svg_icon)) {

            $icon = \App\Models\Icon::find($this->svg_icon);
            $modifiedPath = $icon->path;

            if (!strpos($modifiedPath, 'SVG/png/') && !strpos($modifiedPath, '-inv.svg')) {
                $modifiedPath = Str::replace('SVG/', 'SVG/png/', $modifiedPath);
                $modifiedPath = Str::replaceLast('.svg', '-inv.svg', $modifiedPath);
            }

            return $icon ?  url($modifiedPath) : url('/dashboard_assets/assets/images/svg-icon/SVG/png/info-circle-linear-inv.svg');
        }


        $modifiedPath = Str::replace('SVG/', 'SVG/png/', $this->svg_icon);
        $modifiedPath = Str::replaceLast('.svg', '-inv.svg', $modifiedPath);


        return url('/dashboard_assets/assets/images/svg-icon/SVG/png/info-circle-linear-inv.svg');
    }

    /** Methods */

    public function allowedMethods()
    {
        return filterAllowedPaymentMethods($this->payment_methods ?? []);
    }

    public function availableTimes($date, $to_date = null)
    {
        if (!$date) {
            throw ValidationException::withMessages([
                'code' => __('Invalid service.'),
            ]);
        }

        $times = [];

        $from = Carbon::parse($date);

        $to = Carbon::parse($to_date);

        $daysDifference = ceil($from->diffInDays($to));

        if ($daysDifference <= 1) {
            $to = $to->addDay();
        }

        $price = 0;

        if ($this->time_type == \App\Models\Service::DAYS || $this->schedule_type == \App\Models\Service::OPEN) {
            $interval = self::getIntervalByDuration('day'); // Get the interval based on duration
            $time = $this->times()
                ->where(function ($query) use ($from, $to) {
                    $query->whereBetween('specific_date', [$from, $to])
                        ->orWhere(function ($query) use ($from, $to) {
                            // Check if the existing booking covers the entire requested range
                            $query->where('specific_date', '<=', $from)
                                ->where('specific_date', '>=', $to);
                        });
                })
                ->get();
        } else {
            $interval = self::getIntervalByDuration('minute', $this->period_time ?? 60); // Get the interval based on duration
            $time_db = $this->times()->where('specific_date', $from)->first();
        }

        $timeSlotType = 'day';

        if ($this->schedule_type != \App\Models\Service::OPEN && $this->time_type == self::HOUR) {

            $timeSlotType = self::HOUR;
        }

        while ($from->lt($to)) {
            $slotStart = $from->clone();
            $slotEnd = $from->clone()->add($interval);

            // If slot end exceeds the allowed time
            if ($slotEnd->gt($to)) {
                break;
            }

            // Check if the time slot is available (this can be your custom logic)
            $isAvailable = self::isTimeSlotAvailable($slotStart, $slotEnd, $timeSlotType);
            if ($this->time_type == \App\Models\Service::DAYS ||  $this->schedule_type == \App\Models\Service::OPEN) {

                $time_db = $time->where('specific_date', $slotStart->toDateString())->first();
                if ($time_db || $this->schedule_type == \App\Models\Service::OPEN) {

                    $times[] = [
                        'id'        => 0,
                        'from'      => $slotStart->toDateString(),
                        'to'        => $slotEnd->toDateString(),
                        'available' => (bool) $isAvailable,
                        'price'     => (float) $this->price,
                    ];
                }
                $price += (float) $this->price;
            } else {
                if ($time_db && $time_db->available_from <= $slotStart->format('H:i:s') && $time_db->available_to > $slotStart->format('H:i:s') || $this->schedule_type == \App\Models\Service::OPEN) {
                    $times[] = [
                        'id'        => 0,
                        'from'      => $slotStart->locale('en')->isoFormat('h:mm A'),
                        'to'        => $slotEnd->locale('en')->isoFormat('h:mm A'),
                        'available' => (bool) $isAvailable,
                        'price'     => (float) $this->price,
                    ];
                }
                $price = $this->price;
            }

            // Move to the next slot
            $from->add($interval);
        }

        return [
            'total_price' => formatPrice($price),
            'times'       => $times
        ];
    }
    public function availableDates($date = null)
    {

        $cacheKey = $this->getCacheKeyForAvailableDates();
        $cacheDuration = now()->addDays(10); // Set the cache duration to 30 minutes or adjust as needed
        // Try to get the cached available dates
        return Cache::remember($cacheKey, 3600 * 24, function () use ($date) {
            logger()->info('cache for service id : ' . $this->id);
            return $this->computeAvailableDates($date);
        });
    }


    // Compute available dates without caching
    public function computeAvailableDates($date = null)
    {

        $startDate = Carbon::now()->inApplicationTimezone();
        // $endDate = ($this->schedule_type != \App\Models\Service::OPEN)
        //     ? $startDate->copy()->endOfYear()
        //     : $startDate->copy()->addYear()->endOfYear();
        $endDate = $startDate->copy()->addYear();

        if ($startDate->eq($endDate)) {
            $endDate->addDay();
        }

        // $interval = $this->time_type === \App\Models\Service::DAYS || $this->schedule_type === \App\Models\Service::OPEN
        //     ? self::getIntervalByDuration('day')
        //     : self::getIntervalByDuration('minute', $this->period_time ?? 60);
        $interval = self::getIntervalByDuration('day');

        // $timeSlotType = ($this->schedule_type != \App\Models\Service::OPEN && $this->time_type == self::HOUR) ? self::HOUR : 'day';
        $timeSlotType = 'day';

        // Eager load related models once
        $this->loadMissing(['times', 'paidBookings']);
        $dates = [];

        // Iterate through time slots efficiently
        while ($startDate->lt($endDate)) {
            $slotStart = $startDate->copy();
            $slotEnd = $startDate->copy()->add($interval);

            if ($slotEnd->gt($endDate)) {
                break;
            }

            if ($this->isTimeSlotAvailable($slotStart, $slotEnd, $timeSlotType)) {
                $dates[] = $slotStart->toDateString();
            }

            $startDate->add($interval);
        }

        return $dates;
    }

    // Generate a unique cache key for available dates
    public function getCacheKeyForAvailableDates(): string
    {
        $scheduleType = $this->schedule_type;
        $timeType = $this->time_type;
        $periodTime = $this->period_time ?? 'default';
        $lastModified = $this->updated_at ?? now();

        return "service_{$this->id}_available_dates_{$scheduleType}_{$timeType}_{$periodTime}_{$lastModified}";
    }

    public function isTimeSlotAvailable(Carbon $from, Carbon $to, $type): bool
    {
        $requestedTime = $from->format('H:i:s');
        $currentTime = Carbon::now()->inApplicationTimezone()->format('H:i:s');

        if ($type === self::HOUR && $from->isToday() && $requestedTime < $currentTime) {
            return false;
        }


        $existingTimes = $this->times->where('specific_date', $from->toDateString());

        if ($type === self::HOUR) {
            $existingTimes = $existingTimes->where('available_from', '<=', $requestedTime)
                ->where('available_to', '>=', $requestedTime);
        }

        if ($existingTimes->isEmpty() && $this->schedule_type !== \App\Models\Service::OPEN) {
            return false;
        }


        if ($this->number_of_can_booking === 0) {
            return true;
        }

        $existingBooking = ($type === self::HOUR)
            ? $this->paidBookings->filter(fn($booking) => $from->toDateTimeString() === $booking->start_date)
            : $this->paidBookings->filter(fn($booking) => $from->between(
                Carbon::parse($booking->start_date),
                Carbon::parse($booking->end_date)->addDay()
            ));

        if ($this->number_of_can_booking && $existingBooking->count() > 0 && $existingBooking->count() < $this->number_of_can_booking) {
            return true;
        }

        return !$existingBooking->isNotEmpty();
    }

    /**
     * Get the Carbon interval based on the duration type.
     */
    private static function getIntervalByDuration(string $duration, $minutes = 60): \DateInterval
    {
        switch ($duration) {
            case 'minute':
                return \Carbon\CarbonInterval::minutes($minutes);
            case 'hour':
                return \Carbon\CarbonInterval::hour();
            case 'day':
                return \Carbon\CarbonInterval::day();
            case 'week':
                return \Carbon\CarbonInterval::week();
            case 'month':
                return \Carbon\CarbonInterval::month();
            case 'year':
                return \Carbon\CarbonInterval::year();
            default:
                throw ValidationException::withMessages([
                    'code' => __('Invalid duration type.'),
                ]);
        }
    }

    public function scopeFilter($query)
    {
        return $query
            ->when(request()->query('name'), function ($query) {
                $query->where('name->ar', 'LIKE', '%' . request()->query('name') . '%')
                    ->orWhere('name->en', 'LIKE', '%' . request()->query('name') . '%');
            })
            ->when(request()->query('category'), function ($query) {
                $query->whereHas('categories', function ($query) {
                    $query->whereIn('service_category_id', [request()->query('category')]);
                });
            });
    }

    public function gallery()
    {
        $this->mediaUrls = new Collection();

        $this->getMedia('gallery')->each(fn($medium) =>  $this->mediaUrls->push($medium->getFullUrl()));

        return $this->mediaUrls;
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function paidBookings()
    {
        return $this->hasMany(Booking::class)
            ->where('status', '<>', \App\Models\Booking::UNPAIED);
    }

    /**
     * Get the service that owns the price.
     */
    public function times()
    {
        return $this->hasMany(ServiceTime::class);
    }

    public function questions()
    {
        return $this->hasMany(ServiceQuestion::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ServiceCategory::class, 'category_service');
    }

    public function scopeHaveDate($query)
    {
        return $query->whereHas('questions', function ($query) {
            return $query
                ->whereIn('type', ['date_range', 'time_select']);
        });
    }

    public function scopeHaveQuestions($query)
    {
        return $query->whereHas('questions', function ($query) {
            return $query
                ->whereNotIn('type', ['date_range', 'time_select']);
        });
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

    public function hasQuestions(): bool
    {
        return $this->questions()
            ->whereNotIn('type', ['date_range', 'time_select'])
            ->exists();
    }
}
