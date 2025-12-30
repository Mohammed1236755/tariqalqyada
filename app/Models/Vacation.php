<?php

namespace App\Models;

use App\Classes\VacationInput;
use App\Notifications\Vacation as VacationNotification;
use Spatie\Activitylog\LogOptions;
use App\Settings\VacationSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Spatie\SchemalessAttributes\Casts\SchemalessAttributes;

class Vacation extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $guarded = ['id'];

    public final const PENDING = '1';
    public final const REVIEW = '2';
    public final const REJECTED = '3';
    public final const ACCEPTED = '4';
    public final const INCOMPLETE = '5';

    public $casts = [
        'payload' => SchemalessAttributes::class,
    ];

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
            'edit',
            'delete',
            'change_visible',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function scopeWithPayload(): Builder
    {
        return $this->payload->modelScope();
    }

    public function getStructure()
    {

        if (!$this->payload->get('structure')) {
            return [];
        }

        $structure = VacationSettings::formatStructure($this->payload->get('structure'), $this->payload->get('inputs_count', 5));

        foreach ($structure as $pageIndex => $pages) {
            foreach ($pages as $inputIndex => $input) {
                if (in_array($input['type'], [VacationInput::FILE, VacationInput::FILES])) {
                    $urls = [];
                    if (isset($input['value'])) {
                        foreach ($input['value'] as $url) {
                            if ($url) {
                                $urls[] = Storage::disk('public')->url($url);
                                unset($structure[$pageIndex][$inputIndex]['value']);
                            }
                        }
                    }
                    $structure[$pageIndex][$inputIndex]['urls'] = $urls;
                } else {
                    if (!isset($structure[$pageIndex][$inputIndex]['value'])) {
                        $structure[$pageIndex][$inputIndex]['value'] = '';
                    }
                }
            }
        }

        return $structure;
    }

    public function getAllInputStructure()
    {
        if ($this->payload->get('structure')) {
            return VacationSettings::formatStructure($this->payload->get('structure'), count($this->payload->get('structure')))[0];
        }

        return [];
    }

    public function getIncomplete()
    {
        $incomplete = VacationSettings::formatStructure($this->payload->get('incomplete', []), $this->payload->get('inputs_count', 5));

        foreach ($incomplete as $pageIndex => $pages) {
            foreach ($pages as $inputIndex => $input) {
                // unset values incase of incomplete
                unset($incomplete[$pageIndex][$inputIndex]['value']);
            }
        }

        return $incomplete;
    }

    public function number()
    {
        return generateNumberWithHash($this->id);
    }

    public function statusText($locale = null)
    {
        if (!$locale) {
            $locale = app()->getLocale();
        }

        return static::statusesText($locale)[$this->status];
    }

    public static function statusesText($locale = null)
    {
        if (!$locale) {
            $locale = app()->getLocale();
        }

        return [
            static::PENDING     => __(key: 'Pending', locale: $locale),
            static::REVIEW      => __(key: 'Review', locale: $locale),
            static::REJECTED    => __(key: 'Rejected', locale: $locale),
            static::ACCEPTED    => __(key: 'Accepted', locale: $locale),
            static::INCOMPLETE  => __(key: 'Incomplete',  locale: $locale),
        ];
    }

    public function statusColor()
    {
        return [
            static::PENDING => [
                'text_color' => "#4C82F7",
                'bg_color'   => "#4C82F712",
            ],
            static::INCOMPLETE => [
                'text_color' => "#28a3c1",
                'bg_color'   => "#28a3c112",
            ],
            static::REVIEW => [
                'text_color' => "#FCC032",
                'bg_color'   => "#FCC03212",
            ],
            static::ACCEPTED => [
                'text_color' => "#32CFA3",
                'bg_color'   => "#32CFA312",
            ],
            static::REJECTED    => [
                'text_color' => "#FF0031",
                'bg_color'   => "#FF003112",
            ],
        ][$this->status];
    }

    public function notifyAboutChangingStatus()
    {
        $this->client->alerts()->create([
            'title'   => app(\App\Settings\ApplicationSettings::class)->app_name,
            'content' => __(key: 'Your Vacation :number Status Has Changed To :status', replace: ['number' => $this->number(), 'status' => $this->statusText($this->client->locale)], locale: $this->client->locale),
            'model'   => 'vacation',
            'model_id' => $this->id,
        ]);
    }

    public function statusBadge()
    {
        try {
            return [
                static::PENDING       => 'badge-primary-new',
                static::INCOMPLETE    => 'badge badge-warning deliver',
                static::REVIEW        => 'badge-warning-3',
                static::ACCEPTED      => 'badge-success',
                static::REJECTED      => 'badge badge-danger',
            ][$this->status];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public static function getStatusText($status)
    {
        try {
            return [
                static::PENDING     => __(key: 'Pending'),
                static::REVIEW      => __(key: 'Review'),
                static::REJECTED    => __(key: 'Rejected'),
                static::ACCEPTED    => __(key: 'Accepted'),
                static::INCOMPLETE  => __(key: 'Incomplete',),
            ][$status];
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    public static function getStatusBadge($status)
    {
        try {
            return [
                static::PENDING       => 'badge-primary-new',
                static::INCOMPLETE    => 'badge badge-warning deliver',
                static::REVIEW        => 'badge-warning-3',
                static::ACCEPTED      => 'badge-success',
                static::REJECTED      => 'badge badge-danger',
            ][$status];
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }

    public function status(): Attribute
    {
        return Attribute::make(
            get: fn($value) => boolval($value) ? $value : static::PENDING,
        );
    }

    public function notificationIcon()
    {
        if ($this->status == static::INCOMPLETE) {
            return "icon-element-plus";
        }
        return "icon-element-plus";
    }

    public function notificationText()
    {
        if ($this->status == static::INCOMPLETE) {
            return __('Request :number has been completed', ['number' => $this->number()]);
        }
        return __('Request :number Has Been Created', ['number' => $this->number()]);
    }

    public function notifyDashboard()
    {
        return notifiyAllUsers(new VacationNotification($this, $this->notificationText(), $this->notificationIcon()));
    }

    /** Relations */

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
