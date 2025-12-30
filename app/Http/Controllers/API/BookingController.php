<?php

namespace App\Http\Controllers\API;

use App\Classes\Tamara;
use App\Models\Booking;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Response\HttpResponse;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\Booking\StoreRequest;
use App\Http\Requests\Booking\ViewRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\Booking\GeneralResource as BookingResource;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{



    public function index()
    {
        $currentBookings = client()
            ->bookings()
            ->payedOrView()
            ->whereIn('bookings.arrived_status', [\App\Models\Booking::PENDING])
            ->latest('id')
            ->with(['service.paidBookings', 'service.times', 'coupon', 'questions'])
            ->get();

        $previousBookings = client()
            ->bookings()
            ->payedOrView()
            ->whereIn('bookings.arrived_status', [\App\Models\Booking::ARRIVED, \App\Models\Booking::BOOKING_CANCELED])
            ->latest('id')
            ->with(['service.paidBookings', 'service.times', 'coupon', 'questions'])
            ->get();


        setResponse(message: '', status: true);

        return [
            'data'  => [
                'current_bookings'    => BookingResource::collection($currentBookings),
                'previous_bookings'   => BookingResource::collection($previousBookings)
            ],
            'status'  => HttpResponse::$status,
            'message' => HttpResponse::$message,
        ];
    }

    public function show(Booking $booking)
    {
        return resourceWithAdditional(
            BookingResource::make(
                $booking->load(['service.paidBookings', 'service.times', 'coupon', 'questions'])
            )
        );
    }

    /**
     * Store booking data and associate it with service questions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  BookingService  $bookingService
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeData(Request $request, BookingService $bookingService)
    {
        // Step 1: Validate the incoming request
        $bookingService->validateRequest($request);

        // Initialize variables
        $questions = [];

        // Step 2: Retrieve the service
        $service = $bookingService->findService($request->get('service_id'));

        // Step 3: Check if the service has reached its booking limit
        if (
            $service && $service->total_number_of_times_of_booking != null &&
            $service->total_number_of_times_of_booking != 0 &&
            $service->total_number_of_times_of_booking <= $service->paidBookings()->count()
        ) {
            throw ValidationException::withMessages([
                'wallet' => __('The booking for this service has been completed.'),
            ]);
        }

        // Step 4: Process questions and calculate the price if applicable
        if ($request->questions && is_array($request->questions)) {
            $questions = $bookingService->processQuestions($request->questions);
        }

        // Step 5: Calculate the price
        $price = $bookingService->calculatePrice($service, $questions);

        // Step 6: Get booking dates
        list($has_date, $date_from, $date_to) = $bookingService->getDate($questions);

        // Step 7: Create a booking
        $booking = $bookingService->createBooking($request->service_id, $price, $date_from, $date_to);

        // Step 8: Store questions
        if ($request->questions && is_array($request->questions)) {
            $bookingService->storeQuestions($booking, $questions);
        }

        return resourceWithAdditional(
            BookingResource::make($booking)
        );
    }


    public function store(StoreRequest $storeRequest)
    {
        /** @var \App\Models\Booking */
        $booking = client()->bookings()->find($storeRequest->booking_id);
        $booking->update($storeRequest->validated());

        if ($storeRequest->hasFile('receipt') and ($storeRequest->payed_by == 'bank_transfer')) {
            $booking
                ->addMediaFromRequest('receipt')
                ->toMediaCollection('receipt');
        }

        return resourceWithAdditional(
            BookingResource::make(
                $booking->fresh()
            )
        );
    }

    public function moyasarVerify($payment_id,  GeneralSettings $generalSettings)
    {
        \Moyasar\Moyasar::setApiKey($generalSettings->moyasar_sk);

        $paymentService = new \Moyasar\Providers\PaymentService();

        try {
            $payment = $paymentService->fetch($payment_id);
        } catch (\Throwable $th) {
            Log::error('BookingController@moyasarVerify' . $th->getMessage());

            setResponse(message: $th->getMessage(), status: false);

            return response()->json(emptyResource(), Response::HTTP_NOT_FOUND);
        }

        Log::info(json_encode($payment));

        if ($payment->status != 'paid') {

            setResponse(message: __('Payment failed'), status: false);

            return emptyResource();
        }

        if (is_numeric($payment->metadata['order_id'])) {
            /** @var \App\Models\Booking */
            $booking = \App\Models\Booking::find($payment->metadata['order_id']);
        } else {
            /** @var \App\Models\Booking */
            $booking = \App\Models\Booking::where('uuid', $payment->metadata['order_id'])->first();
        }

        if (!$booking) {
            throw ValidationException::withMessages([
                'order_id' => __('order_id in meta data is required'),
            ]);
        }


        $booking->update([
            'status'           => \App\Models\Booking::ACTIVE,
            'payment_method'   => Booking::paymentMethodTypeMoyasar($payment),
            'payment_details'  => json_encode($payment)
        ]);

        HttpResponse::$message = __('Payed Successfully');

        return customResource([
            'id'                            => $booking->id,
            'booking_number'                => generateNumberWithHash($booking->id),
            'booking_number_with_out_hash'  => generateNumberWithOutHash($booking->id),
            'bill_url'                      => route('bookings.invoice', $booking)
        ]);
    }

    public function walletVerify(Booking $booking)
    {
        // $booking->load('client');

        Log::info('optional($booking->client)->totalBalance() < $booking->totalDemand()  : ' . optional($booking->client)->totalBalance() . ' : ' . $booking->totalDemandNumber());

        Log::info(json_encode($booking));
        Log::info(json_encode($booking->client));

        if (optional($booking->client)->totalBalance() < $booking->totalDemandNumber()) {
            throw ValidationException::withMessages([
                'wallet' => __('Insufficient funds'),
            ]);
        }

        Cache::lock('wallet_booking')->block(seconds: 3, callback: function () use ($booking,) {
            $booking->client->confirmedWithdrawWallets($booking->totalDemandNumber(), [
                'title'     => 'Booking',
                'model'     => json_encode($booking)
            ]);

            $booking->update([
                'status'           => \App\Models\Booking::ACTIVE,
                'payment_method'   => \App\Models\Booking::WALLET,
            ]);
        });

        HttpResponse::$message = __('Payed Successfully');

        return customResource([
            'id'                            => $booking->id,
            'booking_number'                => generateNumberWithHash($booking->id),
            'booking_number_with_out_hash'  => generateNumberWithOutHash($booking->id),
            'bill_url'                      => route('bookings.invoice', $booking)
        ]);
    }

    public function bankTransferVerify(Booking $booking, ViewRequest $viewRequest)
    {
        $booking->update([
            'payment_method'   => \App\Models\Booking::BANK_TRANSFER,
            'status' => \App\Models\Booking::REVIEW
        ]);

        return customResource([
            'id'                            => $booking->id,
            'booking_number'                => generateNumberWithHash($booking->id),
            'booking_number_with_out_hash'  => generateNumberWithOutHash($booking->id),
            'bill_url'                      => route('bookings.invoice', $booking)
        ]);
    }

    public function tabbyVerify($payment_id,  GeneralSettings $generalSettings)
    {
        $response = Http::withHeaders(['Content-type' => 'application/json', 'Authorization' => 'Bearer ' . $generalSettings->tabby_sk])->get('https://api.tabby.ai/api/v1/payments/' . $payment_id);

        $payload = json_decode($response->body());

        Log::info('tabby payment');

        Log::info($response->body());

        if ($payload->status == 'AUTHORIZED') {

            /** @var \App\Models\Booking */
            $booking = Booking::find($payload->order->reference_id);

            if ($booking) {

                $booking->update([
                    'status'           => \App\Models\Booking::ACTIVE,
                    'payment_method'   => \App\Models\Booking::TABBY_PAY,
                    'payment_details'  => $response->body()
                ]);

                HttpResponse::$message = __('Payed Successfully');

                return customResource([
                    'id'                            => $booking->id,
                    'booking_number'                => generateNumberWithHash($booking->id),
                    'booking_number_with_out_hash'  => generateNumberWithOutHash($booking->id),
                    'bill_url'                      => route('bookings.invoice', $booking)
                ]);
            }
        }

        setResponse(message: __('Payment failed'), status: false);

        return emptyResource();
    }



    /**
     * Handle Tamara Checkout and return checkout URL.
     *
     * @param  Booking  $booking
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handleTamaraCheckout(Booking $booking, Request $request)
    {
        try {
            // Validate that the booking and its client exist
            if (!$booking || !$booking->client) {
                setResponse(message: __('Payment failed'), status: false);
                return emptyResource();
            }

            Log::info('Tamara payment initiated 22');

            // Check payment options availability (e.g., installments available)
            $tamara = new Tamara();
            $checkResponse = $tamara->checkPaymentOptionsAvailability([
                'phone' => '00966' . $booking->client->phone_number,
                'total' => $booking->totalDemandNumber()
            ]);
            Log::info('Tamara pre-check response', $checkResponse);

            $availablePaymentLabels = $checkResponse['available_payment_labels'] ?? [];
            $hasInstalments = false;
            foreach ($availablePaymentLabels as $label) {
                if (isset($label['payment_type']) && $label['payment_type'] === 'PAY_BY_INSTALMENTS') {
                    $hasInstalments = true;
                    break;
                }
            }

            if (!$hasInstalments) {
                setResponse(message: __('Payment failed: Instalment option not available'), status: false);
                return emptyResource();
            }

            // Prepare order details for creating the checkout session
            $order = [
                'order_num' => $booking->id,
                'total'     => $booking->totalDemandNumber(),
                'notes'     => 'Booking the service ' . $booking->service->name,
            ];

            // Split the client's name into first and last names.
            $fullName = trim($booking->client->name);
            $nameParts = explode(' ', $fullName);
            $firstName = $nameParts[0];
            $lastName  = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';

            $consumer = [
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'phone'      => $booking->client->phoneNumberWithCountryCode(),
                'email'      => $booking->client->email,
            ];

            $service = $booking->service;

            // Optionally, prepare URL callbacks for success, failure, cancel and notification
            $urls = [
                'success'      => "tamara://checkout/success",
                'failure'      => "tamara://checkout/failure",
                'cancel'       => "tamara://checkout/cancel",
                'notification' => "tamara://checkout/notification",
            ];

            $products[] = [
                'id'              => $service->id,
                'name'            => $service->name,
                'type'            => 'Digital',
                'sku'             => $service->id,
                'image_url'       => $service->thumbnail() ?? $service->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg'),
                'discount_amount' => 0,
                'tax_amount'      => 0,
                'quantity'        => 1,
                'unit_price'      => 1,
                'total'           => $booking->totalDemandNumber(),
            ];

            // Create the checkout session with Tamara
            $sessionResponse = $tamara->createCheckoutSession($order, $products, $consumer, [], [], $urls);

            // Check if a checkout URL exists in the response
            if (isset($sessionResponse['checkout_url'])) {
                setResponse(message: '', status: true);
                return customResource([
                    'id'           => $booking->id,
                    'checkout_url' => $sessionResponse['checkout_url'],
                ]);
            }

            setResponse(message: __('Payment failed'), status: false);
            return emptyResource();
        } catch (\Exception $e) {
            Log::error('Error in handleTamaraCheckout', ['exception' => $e]);

            setResponse(message: __('Payment failed'), status: false);
            return emptyResource();
        }
    }

    /**
     * Verify Tamara payment and update the booking status.
     *
     * @param  Booking         $booking
     * @param  Request         $request
     * @param  GeneralSettings $generalSettings
     * @return \Illuminate\Http\Response
     */
    public function tamaraVerify(Booking $booking, Request $request, GeneralSettings $generalSettings)
    {
        try {
            // Retrieve the order ID (using the booking ID)
            $orderId = $booking->id;

            // Retrieve the order details from Tamara using the provided order ID.
            $tamara = new Tamara();
            $orderDetail = $tamara->getOrderDetails($orderId);

            Log::info('Tamara order details', $orderDetail);

            // Check if the payment status in the returned order details indicates approval.
            if (isset($orderDetail['status']) && in_array($orderDetail['status'], ['approved', 'authorised'])) {
                $authoriseOrder = $tamara->AuthoriseOrder($orderDetail['order_id']);

                Log::info('Tamara order Authorise', $authoriseOrder);

                if (isset($authoriseOrder['status']) && $authoriseOrder['status'] === 'authorised') {
                    // Update booking record
                    $booking->update([
                        'status'          => Booking::ACTIVE,
                        'payment_method'  => Booking::TAMARA_PAY,
                        'payment_details' => json_encode($orderDetail)
                    ]);

                    setResponse(message: __('Payment Successful'), status: true);

                    return customResource([
                        'id'                           => $booking->id,
                        'booking_number'               => generateNumberWithHash($booking->id),
                        'booking_number_with_out_hash' => generateNumberWithOutHash($booking->id),
                        'bill_url'                     => route('bookings.invoice', $booking)
                    ]);
                }
            }

            setResponse(message: __('Payment failed'), status: false);
            return emptyResource();
        } catch (\Exception $e) {
            Log::error('Error in tamaraVerify', ['exception' => $e]);

            setResponse(message: __('Payment failed'), status: false);
            return emptyResource();
        }
    }

    public function checkCoupon($code)
    {
        $coupon = \App\Models\Coupon::where('code', $code)->where('model_name', 'booking')->first();

        if (!$coupon?->visible) {
            throw ValidationException::withMessages([
                'code' => __('code is inactive.'),
            ]);
        }

        \App\Models\Coupon::verify($coupon);

        return [
            'data'  => [
                'id'                        => $coupon->id,
                'code'                      => $coupon->code,
                'type'                      => $coupon->type,
                'value'                     => $coupon->value,
                'except_discount_products'  => (bool) $coupon->except_discount_products
            ],
            'message'   => '',
            'status'    => true
        ];
    }
}
