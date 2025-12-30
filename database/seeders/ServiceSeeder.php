<?php

namespace Database\Seeders;

use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::factory()->count(10)->create();
        $faker = \Faker\Factory::create();
        $models = [
            \App\Models\Service::class,
        ];

        // $today = now()->format('Y-m-d'); // Today's date
        $today = now()->format('Y-m-d'); // Today's date
        $endOfYear = now()->endOfYear()->format('Y-m-d'); // Last day of the current year
        // $durations_keys = ['hour', 'day', 'week', 'month', 'year'];
        foreach ($models as $model) {
            foreach ($model::all() as $item) {

                if ($item->has_time_options && $item->schedule_type != \App\Models\Service::OPEN) {
                    $rand_days = rand(1, 2);
                    for ($i = 0; $i < $rand_days; $i++) {
                        $date_from = $faker->dateTimeBetween($today, $endOfYear)->format('Y-m-d');
                        $time_from = $faker->numberBetween(0, 23); // Generate an hour between 0 and 23
                        $time_from_formatted = sprintf('%02d:00:00', $time_from); // Format it as HH:00:00

                        $time_to = $faker->numberBetween($time_from + 1, 23); // Ensure `time_to` is after `time_from`
                        $time_to_formatted = sprintf('%02d:00:00', $time_to); // Format it as HH:00:00

                        $this->generateTimeOptions($item, $date_from, $time_from_formatted, $time_to_formatted);
                    }
                }
            }
        }
    }

    private function generateTimeOptions(Service $service, $selectedDate, $availableFrom, $availableTo)
    {
        $startDate = Carbon::parse($selectedDate);
        $endDate =  Carbon::now()->endOfYear();

        while ($startDate->lessThanOrEqualTo($endDate)) {
            $service->times()->updateOrCreate([
                'specific_date' => $startDate->format('Y-m-d'),
            ], [
                'service_id' => $service->id,
                'day_of_week' => ex_days($startDate->format('l')),
                // 'date' => $startDate->format('Y-m-d'),
                'available_from' => $availableFrom,
                'available_to' => $availableTo,
            ]);
            $startDate->addDay(); // Move to the next week
        }
    }
}
