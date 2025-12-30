<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use App\Models\Rating;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;

class RatingImport implements ToModel, WithBatchInserts, WithSkipDuplicates, WithChunkReading, WithHeadingRow
{
    use Importable;

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $validator = Validator::make($row, [
            'asm_alkayn'        => ['required','string'],
            'asm_almstkhdm'     => ['required','string'],
            'altkyym'           => ['required','string'],
            'aandd_alngom'      => ['required'],
            'altarykh_oalokt'   => ['required']
        ]);

        if ($validator->fails()) {
            return null;
        }

        $client = \App\Models\Client::where('name', $row['asm_almstkhdm'])->first();
        
        if (!$client) {
            return null;
        }

        $place = \App\Models\Place::where('name' , $row['asm_alkayn'])->first();
        
        if (!$place) {
            return null;
        }

        $data = [
            'client_id'     => $client->id,
            'rateable_type' => \App\Models\Place::class,
            'rateable_id'   => $place->id,
            'visible'       => true,
            'stars'         => $row['aandd_alngom'],
            'review'        => $row['altkyym'],
        ];


        return new Rating($data);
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
