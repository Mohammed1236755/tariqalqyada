<?php

namespace App\Traits;

use Carbon\Carbon;

trait DateFilter
{
    public $start_date;
    public $end_date;

    public function mountDateFilter()
    {
        $this->setStartDate();
    }

    private function setStartDate()
    {
        $start_date = Carbon::parse('2020-01-01T00:00:02')->toDateString();

        $end_date = Carbon::now()->toDateString();

        $this->start_date = request()->query('start_date', $start_date);

        $this->end_date = request()->query('end_date', $end_date);
    }
}
