<?php

namespace App\Aspect;

use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class ClientAspect extends SearchAspect
{
    public function getResults(string $term): Collection
    {
        return \App\Models\Client::globalSearch($term);
    }

    public function getType(): string
    {
        return 'Clients';
    }
}
