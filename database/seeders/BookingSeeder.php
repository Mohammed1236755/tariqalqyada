<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Service;
use App\Models\Order;
use App\Models\Booking;
use App\Models\Coupon;
use App\Services\BookingService;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(BookingService $bookingService): void
    {
        ini_set('memory_limit', '-1');

        $count = 10;
        $progressBar = $this->command->getOutput()->createProgressBar($count);

        $progressBar->start();

        for ($i = 0; $i < $count; $i++) {
            $service = $this->getRandomService();
            $client = $this->getRandomClient();
            $coupon = $this->getRandomCoupon();

            if (!$service || !$client) {
                continue;
            }

            $questions = $this->generateQuestions($service);
            list($dateFrom, $dateTo) = $this->calculateDates($service);

            // Process questions and calculate price
            $processedQuestions = $bookingService->processQuestions($questions);
            $price = $bookingService->calculatePrice($service, $processedQuestions);
            list($hasDate, $dateFrom, $dateTo) = $bookingService->getDate($processedQuestions);

            // Create booking
            $bookingData = $this->prepareBookingData($service, $client, $coupon, $price, $dateFrom, $dateTo);
            $booking = Booking::factory()->create($bookingData);

            // Store associated questions
            $bookingService->storeQuestions($booking, $processedQuestions);

            $progressBar->advance();
        }

        $progressBar->finish();
    }

    /**
     * Get a random service.
     */
    private function getRandomService(): ?Service
    {
        return Service::inRandomOrder()->with('questions', 'times', 'paidBookings')->first();
    }

    /**
     * Get a random client.
     */
    private function getRandomClient(): ?Client
    {
        return Client::inRandomOrder()->first();
    }

    /**
     * Get a random client.
     */
    private function getRandomCoupon(): ?Coupon
    {
        return Coupon::where('model_name', 'booking')->inRandomOrder()->first();
    }

    /**
     * Generate random questions based on the service's question types.
     */
    private function generateQuestions(Service $service): array
    {
        $questionArray = [];
        $availableDates = $service->availableDates();

        foreach ($service->questions as $question) {
            $questionArray[] = match ($question->type) {
                'date_range' => [
                    'id' => $question->id,
                    'date_from' => $availableDates[0] ?? Carbon::now(),
                    'date_to' => $availableDates[1] ?? Carbon::now()->addDay(),
                ],
                'time_select' => [
                    'id' => $question->id,
                    'time_from_to' => '09:00 AM _ 05:00 PM',
                ],
                'text' => [
                    'id' => $question->id,
                    'text_value' => arabicFaker()->name,
                ],
                'file' => [
                    'id' => $question->id,
                    'file_value' => \Illuminate\Http\UploadedFile::fake()->image('test-image.jpg', 640, 480),
                ],
                default => null,
            };
        }

        return array_filter($questionArray);
    }

    /**
     * Calculate date ranges based on service's time type.
     */
    private function calculateDates(Service $service): array
    {
        $dateFrom = Carbon::now();
        $dateTo = $service->time_type === \App\Models\Service::HOUR ? $dateFrom : $dateFrom->addDays(rand(1, 5));
        return [$dateFrom, $dateTo];
    }

    /**
     * Prepare booking data for creation.
     */
    private function prepareBookingData(Service $service, Client $client, ?Coupon $coupon, float $price, $dateFrom, $dateTo): array
    {

        $today = now()->startOfYear()->format('Y-m-d'); // Today's date


        return [
            'service_id'        => $service->id,
            'client_id'         => $client->id,
            'coupon_id'         => $coupon?->id,
            'price'             => $price,
            'start_date'        => $dateFrom,
            'end_date'          => $dateTo,
            'status'            => Booking::ACTIVE,
            'tax'               => 15,
            'payed_by'          => 'moyaser',
            'payment_method'    => Booking::VISA,
            'created_at'        => \Faker\Factory::create()->dateTimeBetween($today, $dateFrom),
            'arrived_status'    => \Faker\Factory::create()->randomElement([Booking::PENDING, Booking::ARRIVED, Booking::BOOKING_CANCELED]),
        ];
    }
}
