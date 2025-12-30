<?php
namespace App\Classes;

use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Tamara
{
    /**
     * @var string
     */
    private string $url;

    /**
     * @var string
     */
    private string $token;

    /**
     * @var string
     */
    private string $countryCode;

    /**
     * @var string
     */
    private string $currency;

    /**
     * @var string
     */
    private string $locale;


    public function __construct()
    {
        $generalSettings = new GeneralSettings();

        $this->url         = (config('tamara.mode') == 'live')? config('tamara.live_url') : config('tamara.test_url');
        $this->token       = $generalSettings->tamara_token;
        $this->countryCode = config('tamara.country_code');
        $this->currency    = config('tamara.currency');
        $this->locale    = config('tamara.locale') ?? 'ar_SA';


        Log::info('Tamara payment initiated token : ' . $this->token . ' , url : ' . $this->url);

    }

    public function createCheckoutSession($order = [],$products = [],$consumer = [],$billing_address= [],$shipping_address=[],$urls =[])
    {
        $url = $this->url . "/checkout";

        $data = [
            'order_reference_id' => $order['order_num'],
            'order_number'       => $order['order_num'],
            'total_amount'       =>
                [
                    'amount'   => $order['total'],
                    'currency' => $this->currency,
                ],
            'description'        => isset($order['notes']) ? $order['notes'] : '',
            'country_code'       => $this->countryCode,
            'payment_type'       => 'PAY_BY_INSTALMENTS',
            'instalments'        => NULL,
            'locale'             => $this->locale,
            'items'              => $this->getOrderItems($products),
            'consumer'           =>
                [
                    'first_name'   => $consumer['first_name'],
                    'last_name'    => $consumer['last_name'],
                    'phone_number' => $consumer['phone'],
                    'email'        => $consumer['email'],
                ],
            'billing_address'    =>
                [
                    'first_name'   => isset($consumer['first_name']) ? $consumer['first_name'] : '',
                    'last_name'    => isset($consumer['last_name']) ? $consumer['last_name'] : '',
                    'line1'        => isset($billing_address['line1']) ? $billing_address['line1'] : '.',
                    'city'         => isset($billing_address['city']) ? $billing_address['city'] : 'Riyadh',
                    'country_code' => $this->countryCode,
                    'phone_number' => isset($consumer['phone']) ? $consumer['phone'] : '',
                ],
            'shipping_address'   =>
                [
                    'first_name'   => isset($consumer['first_name']) ? $consumer['first_name'] : '',
                    'last_name'    => isset($consumer['last_name']) ? $consumer['last_name'] : '',
                    'line1'        => isset($shipping_address['line1']) ? $shipping_address['line1'] : '.',
                    'city'         => isset($shipping_address['city']) ? $shipping_address['city'] : 'Riyadh',
                    'country_code' => $this->countryCode,
                    'phone_number' => isset($consumer['phone']) ? $consumer['phone'] : '',
                ],
            'discount'           =>
                [
                    'name'   => isset($order['discount_name']) ? $order['discount_name'] : "",
                    'amount' =>
                        [
                            'amount'   => isset($order['discount_amount']) ? $order['discount_amount'] : 0,
                            'currency' => $this->currency,
                        ],
                ],
            'tax_amount'         =>
                [
                    'amount'   => isset($order['vat_amount']) ? $order['vat_amount'] : 0,
                    'currency' => $this->currency,
                ],
            'shipping_amount'    =>
                [
                    'amount'   => isset($order['shipping_amount']) ? $order['shipping_amount'] : 0,
                    'currency' => $this->currency,
                ],
            'merchant_url'       =>
                [
                    'success'      => isset($urls['success']) ? $urls['success']  : '',
                    'failure'      => isset($urls['failure']) ? $urls['failure']  : '',
                    'cancel'       => isset($urls['cancel']) ? $urls['cancel']  : '',
                    'notification' => isset($urls['notification']) ? $urls['notification']  : '',
                ]
        ];


        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token
        ])->post($url, $data);

        $responseResult = json_decode($response->getBody()->getContents(), true);
        return $responseResult;
    }

    public function checkPaymentOptionsAvailability($order)
    {
        $url = $this->url . "/checkout/payment-options-pre-check";
        $data = [
            'country'      => $this->countryCode,
            'phone_number' => $order['phone'],
            'order_value'  => [
                'amount'   => $order['total'],
                'currency' => $this->currency
            ]
        ];

        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token
        ])->post($url, $data);

        $responseResult = json_decode($response->getBody()->getContents(), true);
        return $responseResult;
    }

    public function getOrderDetails($orderId)
    {
        $url = $this->url . "/merchants/orders/reference-id/" . $orderId;

        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token
        ])->get($url);
        $responseResult = json_decode($response->getBody()->getContents(), true);
        return $responseResult;
    }

    public function AuthoriseOrder($orderId)
    {
        $url = $this->url . "/orders/$orderId/authorise";

        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token
        ])->post($url);
        $responseResult = json_decode($response->getBody()->getContents(), true);
        return $responseResult;
    }

    public function cancelOrder($order)
    {
        $orderId = $order['id'];

        $url = $this->url . "/orders/$orderId/cancel";

        $data      = [
            'orderId'      => $order['id'],
            'total_amount' => [
                'amount'   => $order['amount'],
                'currency' => $this->currency,
            ]
        ];
        $response  = Http::withHeaders([
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token
        ])->post($url, $data);

        $responseResult = json_decode($response->getBody()->getContents(), true);
        return $responseResult;
    }

    private function getOrderItems($products = [])
    {
        $items = [];
        foreach ($products as $product) {
            $items[] = [
                'reference_id'    => $product['id'],
                'type'            => $product['type'],
                'name'            => $product['name'],
                'sku'             => $product['sku'],
                'image_url'       => $product['image_url'],
                'quantity'        => $product['quantity'],
                'unit_price'      => [
                    'amount'   => $product['unit_price'],
                    'currency' => $this->currency,
                ],
                'discount_amount' => [
                    'amount'   => $product['discount_amount'],
                    'currency' => $this->currency,
                ],
                'tax_amount'      => [
                    'amount'   => $product['tax_amount'],
                    'currency' => $this->currency,
                ],
                'total_amount'    => [
                    'amount'   => $product['total'],
                    'currency' => $this->currency,
                ],
            ];
        }
        return $items;
    }
}