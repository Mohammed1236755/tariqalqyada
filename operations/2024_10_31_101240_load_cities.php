<?php

use App\Models\City;
use Illuminate\Support\Facades\DB;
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
        $cities = json_decode(json: file_get_contents(storage_path('database/cities.json')), associative: true);

        foreach ($cities as &$item) {
            foreach ($item as $key => &$value) {
                if (is_array($value)) {
                    $value = json_encode($value, JSON_UNESCAPED_UNICODE);
                }
            }
        }

        collect($cities)
            ->chunk(1000)
            ->each(function ($chunk) {
                DB::table('cities')->insert($chunk->toArray());
            });
    }
};
