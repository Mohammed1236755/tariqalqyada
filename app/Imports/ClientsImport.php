<?php

namespace App\Imports;

use App\Models\Client;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;
use Illuminate\Support\Str;

class ClientsImport implements ToModel, WithBatchInserts, WithSkipDuplicates, WithChunkReading, WithHeadingRow
{
    use Importable;

    /** @var Collection */
    protected $countries;

    public function __construct(public $updateData)
    {
        $this->loadCountries();
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $validator = Validator::make($row, [
            'albryd_alalktrony' => ['nullable', 'email'],
            'alasm'             => ['required'],
            'algoal'            => ['required', 'numeric'],
            'aldol'             => ['required']
        ]);

        if ($validator->fails()) {
            return null;
        }

        if (\App\Models\Client::where('email', $row['albryd_alalktrony'])->exists()) {
            return null;
        }

        $country = $this->countries->filter(function ($country) use ($row) {
            return Str::contains($country->getTranslation('name', 'ar'), $row['aldol'], true) ||
                Str::contains($country->getTranslation('name', 'en'), $row['aldol'], true);
        })->first();

        if ($this->updateData and $client = \App\Models\Client::where('phone_number', $row['algoal'])->where('country_id', $country?->id)->first()) {
            $client->update([
                'name'              => $row['alasm'] ? $row['alasm'] : $client->name,
                'email'             => $row['albryd_alalktrony'],
            ]);

            if ($country) {
                $client->update([
                    'country_id'    => $country->id
                ]);
            }

            return null;
        }

        do {
            $client_random_id = generateRandomNumber();
        } while (\App\Models\Client::where('client_random_id', $client_random_id)->count());


        $data = [
            'uuid'              => (string) \Illuminate\Support\Str::uuid(),
            'name'              => $row['alasm'],
            'email'             => $row['albryd_alalktrony'],
            'phone_number'      => $row['algoal'],
            'client_random_id'  => $client_random_id,
        ];

        if ($country) {
            $data['country_id'] = $country->id;
        }

        return new Client($data);
    }

    public function loadCountries()
    {
        $this->countries = \App\Models\Country::all();
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
