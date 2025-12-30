<?php

use App\Models\Country;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asynchronously.
     */
    protected bool $async = true;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        $countries = json_decode(file_get_contents(storage_path('database/countries.json')));

        foreach ($countries as $country) {
            Country::create([
                'id'    => $country->id,
                'name'  => [
                    'en'    => $country->name->en,
                    'ar'    => $country->name->ar
                ],
                'payload'   => json_encode($country->payload)
            ]);
        }
    }
};
