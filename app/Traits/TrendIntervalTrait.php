<?php

namespace App\Traits;

use Carbon\Carbon;
use Flowframe\Trend\TrendValue;

trait TrendIntervalTrait
{
    public function getTrendInterval($start_date, $end_date)
    {
        $differenceInDays = $start_date->diffInDays($end_date);
        // dd($differenceInDays);
        if ($differenceInDays > 366) {
            return 'year';
        } elseif ($differenceInDays > 10) {
            return 'month';
        }

        return 'day';
    }

    public function formatDate($date, $per_type)
    {
        return match ($per_type) {
            'day' => Carbon::parse($date)->locale('ar_SA')->inApplicationTimezone()->translatedFormat('m/d'),
            'month' => Carbon::parse($date)->locale('ar_SA')->inApplicationTimezone()->translatedFormat('F'),
            'year' => Carbon::parse($date)->locale('ar_SA')->inApplicationTimezone()->translatedFormat('Y'),
            default => null,
        };
    }


          /**
     * Add previous and next trends if only one trend exists.
     */
    protected static function addPreviousAndNextTrend(TrendValue $trend, $start_date, $end_date, $interval)
    {
        $previousDate = (new static())->calculatePreviousDate($trend->date, $interval);
        $nextDate = (new static())->calculateNextDate($trend->date, $interval);

        return collect([
            (object) ['date' => $previousDate, 'aggregate' => 0], // Previous trend
            $trend, // Current trend
            (object) ['date' => $nextDate, 'aggregate' => 0], // Next trend
        ]);
    }


     /**
     * Calculate the previous date based on the interval.
     */
    protected static function calculatePreviousDate($date, $interval)
    {



        return match ($interval) {
            'day' => Carbon::parse($date)->subDay()->toDateString(),
            'week' => Carbon::parse($date)->subWeek()->toDateString(),
            'month' => Carbon::parse($date)->subMonth()->toDateString(),
            'year' => Carbon::parse($date)->subYear()->toDateString(),
            default => Carbon::parse($date)->subDay()->toDateString(),
        };
    }

    /**
     * Calculate the next date based on the interval.
     */
    protected static function calculateNextDate($date, $interval)
    {
        return match ($interval) {
            'day' => Carbon::parse($date)->addDay()->toDateString(),
            'week' => Carbon::parse($date)->addWeek()->toDateString(),
            'month' => Carbon::parse($date)->addMonth()->toDateString(),
            'year' => Carbon::parse($date)->addYear()->toDateString(),
            default => Carbon::parse($date)->addDay()->toDateString(),
        };
    }

}
