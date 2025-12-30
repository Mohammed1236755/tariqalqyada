<?php

namespace Database\Seeders;

use App\Models\ServiceQuestion;
use App\Models\ServicePrice;
use Illuminate\Database\Seeder;

class ServiceQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            \App\Models\Service::class,
        ];
        foreach ($models as $model) {
            foreach ($model::all() as $item) {

                $item->questions()->delete();
                $has_date = 0;
                if ($item->has_time_options) {
                    $has_date = 1;
                    ServiceQuestion::create([
                        'name'=> ['ar' => 'التاريخ', 'en' => 'Date'],
                        'type' => 'date_range',
                        'service_id' => $item->id
                    ]);

                    if ($item->schedule_type != \App\Models\Service::OPEN && $item->time_type == \App\Models\Service::HOUR) {
                        ServiceQuestion::create([
                            'name'=> ['ar' => 'اختر الفتره', 'en' => 'Select Period'],
                            'type' => 'time_select',
                            'service_id' => $item->id
                        ]);
                    }

                }

                if (rand(0,1) || !$has_date) {
                    for ($i=0; $i < rand(1,3); $i++) {
                        ServiceQuestion::create([
                            'name'=> ['ar' => 'سؤال رقم ' . ($i + 1), 'en' => 'Question No ' . ($i + 1)],
                            'type' => 'text',
                            'service_id' => $item->id
                        ]);
                    }
                }
                if (rand(0,1) || !$has_date) {
                    for ($i=0; $i < rand(1,3); $i++) {
                        ServiceQuestion::create([
                            'name'=> ['ar' => 'ملف رقم ' . ($i + 1), 'en' => 'File No ' . ($i + 1)],
                            'type' => 'file',
                            'service_id' => $item->id
                        ]);
                    }
                }
            }
        }

    }
}
