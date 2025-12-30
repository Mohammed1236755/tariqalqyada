<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\ServiceQuestion;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Validator;

class BookingService
{
    /**
     * Calculate the booking price based on the service and question data.
     *
     * @param  \App\Models\Service  $service
     * @param  array  $questions
     * @return float
     */
    public function calculatePrice(Service $service, array $questions = []): float
    {
        $price = $service->price;

        // Check if there's a date range question to adjust the price
        foreach ($questions as $question) {

            if ($question['type'] === 'date_range') {

                // $daysDifference = $question['value']['date_from']->diffInDays($question['value']['date_to']) + 1;

                $daysDifference = ceil($question['value']['date_from']->diffInDays($question['value']['date_to']));

                if ($daysDifference <= 1) {
                    $daysDifference = 1;
                }

                $price *= $daysDifference;
            }
        }

        return $price;
    }

    /**
     * Calculate the booking date based on the question data.
     *
     * @param  array  $questions
     * @return array
     */
    public function getDate(array $questions): array
    {
        $date_from = $date_to = null;

        $has_date = false;

        $has_time = false;

        $time_from = $time_to = null;

        foreach ($questions as $question) {
            // Handle date range
            if ($question['type'] === 'date_range') {

                $has_date = true;

                $date_from = Carbon::parse($question['value']['date_from']);

                $date_to = Carbon::parse($question['value']['date_to']);
            }

            // Handle time selection
            if ($question['type'] === 'time_select' && !empty($question['value'])) {

                $has_time = true;

                [$time_from, $time_to] = array_map('trim', explode('_', $question['value']));
            }
        }

        // If time selection is present, append it to the date
        if ($has_time && $date_from && $date_to) {

            $date_from = Carbon::parse($date_from->format('Y-m-d') . " $time_from");

            $date_to = Carbon::parse($date_to->format('Y-m-d') . " $time_to");
        }

        return [$has_date, $date_from, $date_to];
    }

    /**
     * Process and validate the questions from the request.
     *
     * @param  array  $questions
     * @return array
     */
    public function processQuestions(array $questions): array
    {
        $processedQuestions = [];

        foreach ($questions as $question) {

            $serviceQuestion = $this->findServiceQuestion($question['id']);

            if (in_array($serviceQuestion->type, ['date_range', 'time_select'])) {

                if ($serviceQuestion->type == 'date_range') {

                    $this->validateDateQuestion($question);

                    $processedQuestions[] = $this->handleDateQuestion($question, $serviceQuestion);
                } else {

                    $this->validateTimeQuestion($question);

                    $processedQuestions[] = $this->handleTimeQuestion($question, $serviceQuestion);
                }
            } else {

                $processedQuestions[] = $this->handleRegularQuestion($question, $serviceQuestion);
            }
        }

        return $processedQuestions;
    }

    /**
     * Find a service question by its ID.
     *
     * @param  int  $questionId
     * @return \App\Models\ServiceQuestion
     */
    private function findServiceQuestion(int $questionId): ServiceQuestion | array
    {
        $serviceQuestion = ServiceQuestion::find($questionId);

        if (!$serviceQuestion) {
            setResponse(message: __('Invalid question ID: ' . $questionId), status: false);
            return emptyResource();
        }

        return $serviceQuestion;
    }

    /**
     * Validate date-related questions.
     *
     * @param  array  $question
     * @return void
     */
    private function validateDateQuestion(array $question): void
    {
        Validator::make($question, [
            'date_from' => ['required', 'date'],
            'date_to'   => ['required', 'date'],
        ])->validate();
    }

    /**
     * Validate date-related questions.
     *
     * @param  array  $question
     * @return void
     */
    private function validateTimeQuestion(array $question): void
    {
        Validator::make($question, [
            'time_from_to' => ['required'],
        ])->validate();
    }

    /**
     * Handle a date-related question.
     *
     * @param  array  $question
     * @param  \App\Models\ServiceQuestion  $serviceQuestion
     * @return array
     */
    private function handleDateQuestion(array $question, ServiceQuestion $serviceQuestion): array
    {
        return [
            'id'    => $serviceQuestion->id,
            'type'  => $serviceQuestion->type,
            'label' => $serviceQuestion->getTranslations('name'),
            'value' => [
                'date_from' => Carbon::parse($question['date_from']),
                'date_to'   => Carbon::parse($question['date_to']),
            ],
        ];
    }

    /**
     * Handle a date-related question.
     *
     * @param  array  $question
     * @param  \App\Models\ServiceQuestion  $serviceQuestion
     * @return array
     */
    private function handleTimeQuestion(array $question, ServiceQuestion $serviceQuestion): array
    {
        return [
            'id'    => $serviceQuestion->id,
            'type'  => $serviceQuestion->type,
            'label' => $serviceQuestion->getTranslations('name'),
            'value' => $question['time_from_to'],
        ];
    }

    /**
     * Handle regular (non-date) questions.
     *
     * @param  array  $question
     * @param  \App\Models\ServiceQuestion  $serviceQuestion
     * @return array
     */
    private function handleRegularQuestion(array $question, ServiceQuestion $serviceQuestion): array
    {
        switch ($serviceQuestion->type) {
            case 'text':

                Validator::make($question, [
                    'text_value' => ['required', 'string'],
                ], [
                    'text_value.required' => __('Please enter the answer to the question:') . $serviceQuestion->name,
                ])->validate();

                return [
                    'id'    => $serviceQuestion->id,
                    'type'  => $serviceQuestion->type,
                    'label' => $serviceQuestion->getTranslations('name'),
                    'value' => $question['text_value'],
                ];
                break;

            case 'file':

                Validator::make($question, [
                    'file_value' => ['required', 'file', File::types(['png', 'jpg', 'doc', 'docx', 'txt', 'pdf'])->max(1024 * 5)],
                ], [
                    'file_value.required' => __('Please enter a file') . $serviceQuestion->name,
                ])->validate();

                return [
                    'id'    => $serviceQuestion->id,
                    'type'  => $serviceQuestion->type,
                    'label' => $serviceQuestion->getTranslations('name'),
                    'value' => $question['file_value'],
                ];
                break;

            case 'date':
                Validator::make($question, [
                    'text_value' => ['required'],
                ], [
                    'text_value.required' => __('Please enter the answer to the question:') . $serviceQuestion->name,
                ])->validate();

                return [
                    'id'    => $serviceQuestion->id,
                    'type'  => $serviceQuestion->type,
                    'label' => $serviceQuestion->getTranslations('name'),
                    'value' => $question['text_value'],
                ];
                break;

            default:
                return [];
                break;
        }
    }

    /**
     * Validate the request data.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function validateRequest(Request $request): void
    {
        $request->validate([
            'service_id'                => ['required', Rule::exists('services', 'id')->withoutTrashed()],
            'questions'                 => ['sometimes', 'required', 'array', 'min:1'],
            'questions.*.id'            => ['sometimes', 'required', Rule::exists('service_questions', 'id')],
            'questions.*.text_value'    => ['sometimes', 'required', 'string'],
            'questions.*.file_value'    => ['sometimes', 'required', 'file', File::types(['png', 'jpg', 'doc', 'docx', 'txt', 'pdf'])->max(1024 * 5)],
        ], [
            'questions.*.text_value.required'  => __('Please enter the required data'),
            'questions.*.file_value.required'  => __('Please enter the required data'),
        ]);
    }


    /**
     * Find the service by ID.
     *
     * @param  int  $serviceId
     * @return \App\Models\Service
     */
    public function findService(int $serviceId): Service | array
    {
        $service = Service::find($serviceId);

        if (!$service) {
            setResponse(message: __('Error, Please Check again'), status: false);
            return emptyResource();
        }

        return $service;
    }


    /**
     * Create a booking and store it in the database.
     *
     * @param  int  $serviceId
     * @param  float  $price
     * @return \App\Models\Booking
     */
    public function createBooking(int $serviceId, float $price, $date_from = null, $date_to = null, $client_id = null): Booking
    {
        return Booking::create([
            'service_id'    => $serviceId,
            'price'         => $price,
            'start_date'    => $date_from,
            'end_date'      => $date_to,
            'client_id'     => $client_id ?? optional(client())->id,
        ]);
    }


    /**
     * Store the associated questions for the booking.
     *
     * @param  \App\Models\Booking  $booking
     * @param  array  $questions
     * @return void
     */
    public function storeQuestions(Booking $booking, array $questions): void
    {
        foreach ($questions as $question) {
            $questionDB = $booking
                ->questions()
                ->create([
                    'type'                => $question['type'],
                    'name'                => $question['label'],
                    'value'               => $question['type'] == 'file' ? null : (is_array($question['value']) ?  json_encode($question['value']) : $question['value']),
                ]);

            if ($question['type'] == 'file') {
                $questionDB
                    ->addMedia($question['value'])
                    ->toMediaCollection('file_upload');
            }
        }
    }
}
