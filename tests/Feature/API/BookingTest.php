<?php

namespace Tests\Feature\API;

use App\Models\Service;
use Tests\TestCase;
use App\Models\Booking;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    protected $service = null;
    protected $questions = [];



    protected function setUp(): void
    {
        parent::setUp();

        if (!$this->service) {
            $this->seedBookings();
        }
    }

    protected function seedBookings()
    {
        if (!$this->service) {
            $this->seed(\Database\Seeders\ServiceSeeder::class);
            $this->seed(\Database\Seeders\ServiceQuestionSeeder::class);
            $this->service = Service::inRandomOrder()
                ->with('questions')
                ->where('schedule_type', \App\Models\Service::OPEN)
                ->first();

            // dd($this->service);

        }

        $this->prepareQuestions();
    }

    protected function prepareQuestions()
    {
        $questions = [];


        $availableDates = $this->service->availableDates();
        $time_from = $time_to = $date_from = $date_to = null;

        if ($this->service->hasDateInputQuestions()) {
            // Determine date and time ranges based on service's time type
            if ($this->service->time_type == \App\Models\Service::HOUR) {
                $date_from = $availableDates[rand(0, count($availableDates) - 1)];
                $date_to = $date_from;
                $availableTimes = $this->service->availableTimes($date_from, $date_to)['times'];

                if (is_array($availableTimes) && count($availableTimes)) {
                    $availableTime = collect($availableTimes)->where('available', true)->random();
                    $time_from = $availableTime['from'];
                    $time_to = $availableTime['to'];
                }
            } else {
                // Handling for non-hour time types
                $index = rand(0, count($availableDates) - 1);
                if (count($availableDates) == 1) {
                    $date_from = $availableDates[0];
                    $date_to = $availableDates[0];
                } else {
                    $date_from = $availableDates[$index];
                    $date_to = $availableDates[rand($index, count($availableDates) - 1)];
                }
            }
        }

        // Iterate through service questions and create appropriate answers
        foreach ($this->service->questions as $question) {
            switch ($question->type) {
                case 'text':
                    $questions[] = [
                        'id' => (int) $question->id,
                        'text_value' => arabicFaker()->name,
                    ];
                    break;

                case 'file':
                    $questions[] = [
                        'id' => (int) $question->id,
                        'file_value' => UploadedFile::fake()->image('id_image.jpg'),
                    ];
                    break;

                case 'date_range':
                    $questions[] = [
                        'id' => (int) $question->id,
                        'date_from' => $date_from,
                        'date_to' => $date_to,
                    ];
                    break;

                case 'time_select':
                    $questions[] = [
                        'id' => (int) $question->id,
                        'time_from_to' => $time_from . ' _ ' . $time_to,
                    ];
                    break;

                default:
                    break;
            }
        }

        $this->questions = $questions;
    }


    public function test_store_booking_data()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $this->seedBookings();

        $response = $this->postJson('/api/bookings/store-data', [
            'questions'     => $this->questions,
            'service_id'    => $this->service->id
        ]);
        $response->assertSuccessful();
    }


    // // DRY: Centralize the service seeding logic
    // protected function seedBookings()
    // {
    //     $this->seed(\Database\Seeders\ServiceSeeder::class);
    //     $this->seed(\Database\Seeders\ServiceQuestionSeeder::class);
    //     $service = Service::inRandomOrder()->haveDate()->with('questions')->where('schedule_type',\App\Models\Service::OPEN)->first();

    //     if (!$service) {
    //         $this->seed(\Database\Seeders\ServiceSeeder::class);
    //         $this->seed(\Database\Seeders\ServiceQuestionSeeder::class);
    //         $service = Service::inRandomOrder()->haveDate()->with('questions')->where('schedule_type',\App\Models\Service::OPEN)->first();
    //     }

    //     $this->service = $service;

    //     $availableDates = $service->availableDates();

    //     if ($service->hasDateInputQuestions()) {

    //         if ($service->time_type == \App\Models\Service::HOUR) {
    //             $date_from = $availableDates[rand(0 , count($availableDates) - 1 )];
    //             $date_to = $date_from;


    //             $availableTimes = $service->availableTimes($date_from,$date_to)['times'];
    //             if (is_array($availableTimes) && count($availableTimes)) {
    //                 $availableTime  = collect($availableTimes)->where('available',true)->random();
    //                 $time_from = $availableTime['from'];
    //                 $time_to = $availableTime['to'];
    //             }
    //         }else{
    //             $index = rand(0 , count($availableDates) - 1 );
    //             if (count($availableDates) == 1) {
    //                 $date_from = $availableDates[0];
    //                 $date_to = $availableDates[0];
    //             }else{
    //                 if (count($availableDates) -1 == $index) {
    //                     $date_from = $availableDates[$index];
    //                     $date_to = $availableDates[$index];
    //                 }else{
    //                     $date_from = $availableDates[$index];
    //                     $date_to = $availableDates[rand($index, count($availableDates) - 1)];
    //                 }
    //             }


    //         }
    //     }

    //     $questions = [];
    //     foreach ($service->questions as $key => $question) {
    //         switch ($question->type) {
    //             case 'text':
    //                 $questions [] = [
    //                     'id' =>(int) $question->id,
    //                     'text_value' => arabicFaker()->name,
    //                 ];
    //                 break;
    //             case 'file':
    //                 $questions [] = [
    //                     'id' =>(int) $question->id,
    //                     'file_value' => UploadedFile::fake()->image('id_image.jpg'),
    //                 ];
    //                 break;
    //             case 'date_range':
    //                 $questions [] = [
    //                     'id' => (int) $question->id,
    //                     'date_from' => $date_from,
    //                     'date_to' => $date_to,
    //                 ];
    //                 break;
    //             case 'time_select':
    //                 $questions [] = [
    //                     'id' => (int) $question->id,
    //                     'time_from_to' => $time_from . ' _ ' . $time_to,
    //                 ];
    //                 break;
    //             default:
    //                 break;
    //         }
    //     }

    //     $this->questions = $questions;
    // }

    public function test_store_booking_data_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $response = $this->postJson('/api/bookings/store-data', [
            'questions'   => '',
            'service_id'  => '',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'questions',
            'service_id',
        ]);
    }

    public function test_store_booking_without_questions()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );


        $this->seedBookings();

        $response = $this->postJson('/api/bookings/store-data', [
            'questions'     => $this->questions,
            'service_id'    => $this->service->id
        ]);
        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'booking_number',
                'booking_number_with_out_hash',
                'service',
                'tax_percentage',
                'amount',
                'price_with_out_tax',
                'payment_method',
                'payment_method_text',
                'status',
                'arrived_status',
                'arrived_status_text',
                'arrived_status_colors',
                'start_date',
                'end_date',
                'created_at',
                'bill_url',
                'qr',
                'qr_invert',
                'since',
            ]
        ]);
    }


    public function test_store_booking_with_data()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );


        $this->seedBookings();

        $response = $this->postJson('/api/bookings/store-data', [
            'questions'     => $this->questions,
            'service_id'    => $this->service->id
        ]);

        $response->assertSuccessful();

        $booking_id = json_decode($response->getContent(), true)['data']['id'];

        $response = $this->postJson('/api/bookings/last-step', [
            'payed_by'      => 'apple_pay',
            'booking_id'       => $booking_id
        ]);

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'uuid',
                'booking_number',
                'booking_number_with_out_hash',
                'service',
                'tax_percentage',
                'amount',
                'price_with_out_tax',
                'payment_method',
                'payment_method_text',
                'status',
                'arrived_status',
                'arrived_status_text',
                'arrived_status_colors',
                'start_date',
                'end_date',
                'created_at',
                'bill_url',
                'qr',
                'qr_invert',
                'since',
            ]
        ]);
    }

    public function test_store_booking_with_data_validation()
    {
        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );



        $response = $this->postJson('/api/bookings/last-step', [
            'payed_by'      => 'apple_pay',
        ]);


        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('booking_id');
    }

    // public function test_show_membership_from_booking_auth()
    // {

    //     $membership = \App\Models\Membership::factory()->create([
    //         'has_form'  => false
    //     ]);

    //     $package = \App\Models\Package::factory()->create([
    //         'membership_id' => $membership->id
    //     ]);

    //     \App\Models\Client::factory()->create();

    //     $booking = \App\Models\Booking::factory()->create([
    //         'package_id'    => $package->id
    //     ]);

    //     $response = $this->getJson("/api/memberships/{$booking->id}/bookings");

    //     $response->assertUnauthorized();
    // }

    // public function test_show_membership_from_booking()
    // {
    //     Sanctum::actingAs(
    //         $client =  \App\Models\Client::factory()->create()
    //     );

    //     $membership = \App\Models\Membership::factory()->create([
    //         'has_form'  => false
    //     ]);

    //     \App\Models\Advantage::factory()->count(10)->create();

    //     $package = \App\Models\Package::factory()->create([
    //         'membership_id' => $membership->id
    //     ]);

    //     $booking = \App\Models\Booking::factory()->create([
    //         'package_id'  => $package->id,
    //         'client_id'   => $client->id
    //     ]);

    //     $response = $this->getJson("/api/memberships/{$booking->id}/bookings");

    //     $response->assertSuccessful();

    //     $response->assertJsonStructure([
    //         'data'  => [
    //             'id',
    //             'name',
    //             'description',
    //             'image',
    //             'cover',
    //             'have_description',
    //             'has_form',
    //             'payment_methods',
    //             'advantages' => [
    //                 [
    //                     'id',
    //                     'content',
    //                 ]
    //             ],
    //             'packages' => [
    //                 [
    //                     'id',
    //                     'price',
    //                     'name',
    //                     'months',
    //                 ]
    //             ],
    //         ]
    //     ]);
    // }

    // public function test_show_membership_from_booking_authorization()
    // {
    //     Sanctum::actingAs(
    //         $client =  \App\Models\Client::factory()->create()
    //     );

    //     $membership = \App\Models\Membership::factory()->create([
    //         'has_form'  => false
    //     ]);

    //     \App\Models\Advantage::factory()->count(10)->create();

    //     $package = \App\Models\Package::factory()->create([
    //         'membership_id' => $membership->id
    //     ]);

    //     $booking = \App\Models\Booking::factory()->create([
    //         'package_id'  => $package->id,
    //         'client_id'   => (\App\Models\Client::factory()->create())->id
    //     ]);

    //     $response = $this->getJson("/api/memberships/{$booking->id}/bookings");

    //     $response->assertForbidden();
    // }

    public function test_pay_with_wallet_unauthorized()
    {
        // $booking = $this->getBooking();

        $response = $this->getJson("/api/bookings/wallet/1");

        $response->assertUnauthorized();
    }

    public function test_pay_with_wallet_insufficient_funds()
    {

        Sanctum::actingAs(
            \App\Models\Client::factory()->create()
        );

        $booking = $this->getBooking();

        $response = $this->getJson("/api/bookings/wallet/{$booking->id}");

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('wallet');
    }

    public function test_pay_with_wallet_success_purchase()
    {

        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );
        $booking = $this->getBooking();

        $price = (int) $booking->price;


        $client->wallet->depositFloat($price);

        $response = $this->getJson("/api/bookings/wallet/{$booking->id}");

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'data'  => [
                'id',
                'booking_number',
                'booking_number_with_out_hash',
                'bill_url',
            ]
        ]);

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);

        $response->assertJsonPath('data.balance', '0');
    }

    // public function test_pay_with_wallet_success_purchase_with_divided_balance_in_recharge_and_gift_wallet()
    // {
    //     // price equals 10
    //     $booking = $this->getBooking();

    //     $price = (int) $booking->package->price;

    //     Sanctum::actingAs(
    //         $client = \App\Models\Client::find($booking->client_id)
    //     );

    //     $client->wallet->depositFloat($price);

    //     $response = $this->getJson("/api/bookings/wallet/{$booking->id}");

    //     $response->assertSuccessful();

    //     $response->assertJsonStructure([
    //         'data'  => [
    //             'id',
    //             'bill_url',
    //             'membership_id'
    //         ]
    //     ]);

    //     $response = $this->getJson('/api/wallet');

    //     $response->assertSuccessful();

    //     $response->assertJsonStructure([
    //         'data'  => [
    //             'balance',
    //         ]
    //     ]);

    //     $response->assertJsonPath('data.balance', '0');
    // }

    public function test_pay_with_wallet_success_purchase_with_divided_balance_in_recharge_and_gift_wallet_with_lefted_balance()
    {


        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        // price equals 10
        $booking = $this->getBooking();

        $booking->service->update([
            'price'             => 10,
        ]);

        $booking->update([
            'price'             => 10,
            'tax_on_merchant'   => true,
            'tax'               => 0
        ]);


        $client->wallet->withDrawFloat($client->wallet->balanceFloat);

        $client->wallet->depositFloat(14);


        $response = $this->getJson("/api/bookings/wallet/{$booking->id}");

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'id',
                'booking_number',
                'booking_number_with_out_hash',
                'bill_url',
            ]
        ]);

        $response = $this->getJson('/api/wallet');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                'balance',
            ]
        ]);

        $response->assertJsonPath('data.balance', '4');

        $response = $this->getJson('/api/wallet/transactions');

        $response->assertSuccessful();

        $response->assertJsonStructure([
            'data'  => [
                [
                    'id',
                    'uuid',
                    'amount_cents',
                    'confirmed',
                    'type',
                    'created_at',
                ]
            ]
        ]);
    }


    public function test_store_booking_bank_account_validation()
    {
        Sanctum::actingAs(
            $client = \App\Models\Client::factory()->create()
        );

        $booking = $this->getBooking();

        $response = $this->postJson('/api/bookings/last-step', [
            'payed_by'      => 'bank_transfer',
            'booking_id'       => $booking->id
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors('receipt');
    }


    private function getBooking(): Booking
    {

        $this->seedBookings();

        $response = $this->postJson('/api/bookings/store-data', [
            'questions'     => $this->questions,
            'service_id'    => $this->service->id
        ]);

        $booking_id = json_decode($response->getContent(), true)['data']['id'];


        return \App\Models\Booking::find($booking_id);
    }
}
