<?php

namespace App\Aspect;

use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class BookingAspect extends SearchAspect
{
    public function getResults(string $term): Collection
    {
        return \App\Models\Booking::globalSearch($term);
    }

    public function getType(): string
    {
        return 'Bookings';
    }
}
