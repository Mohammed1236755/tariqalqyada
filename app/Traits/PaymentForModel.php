<?php

namespace App\Traits;

trait PaymentForModel
{
    /** Status */

    public const ACTIVE = '1';

    public const CANCELED = '2';

    public const EXPIRED = '3';

    public const UNPAIED = '4';

    public const UPGREADED = '5';

    public const REVIEW = '6';

    public const DECLINED = '7';

    // Shpping Type.

    public const NEW = '1';

    public const LICENSE_IN_PROGRESS = '2';

    public const READY_SHIPPING = '3';

    public const DELIVERY_IS_IN_PROGRESS = '4';

    public const DELIVERED = '5';

    public const SHIPPING_CANCELED = '6';



    // arrived Type.
    public const PENDING = '1';

    public const ARRIVED = '2';

    public const BOOKING_CANCELED = '3';


    // Payment Types.

    public const VISA = '1';

    public const MADA = '2';

    public const APPLE_PAY = '3';

    public const MASTERCARD = '4';

    public const TABBY_PAY = '5';

    public const DASBOARD = '6';

    public const BANK_TRANSFER = '7';

    public const WALLET = '8';

    public const CASH = '9';

    public const TAMARA_PAY = '10';

    public static function paymentMethodTypeMoyasar($payment)
    {
        $payment_method = static::APPLE_PAY;

        if (optional($payment->source)->company == 'visa') {
            $payment_method = static::VISA;
        }

        if (optional($payment->source)->company == 'mada') {
            $payment_method = static::MADA;
        }

        if (optional($payment->source)->company == 'mastercard') {
            $payment_method = static::MASTERCARD;
        }

        return $payment_method;
    }

    public function isActive()
    {
        return $this->status == static::ACTIVE;
    }

    public function isBankTransfer()
    {
        return $this->checkPaymentMethod('BANK_TRANSFER');
    }

    public function isCashOnDelivery()
    {
        return $this->checkPaymentMethod('CASH');
    }

    public function paymentMethodImage()
    {
        if ($this->payed_by == 'applepay') {
            return asset('/dashboard_assets/assets/images/payments/apple_pay.png');
        }
        try {

            return [
                static::VISA          => asset('/dashboard_assets/assets/images/payments/visa.png'),
                static::BANK_TRANSFER => asset('/dashboard_assets/assets/images/payments/bank-transfer.png'),
                static::WALLET        => asset('/dashboard_assets/assets/images/payments/wallet.svg'),
                static::MADA          => asset('/dashboard_assets/assets/images/payments/mada.png'),
                static::APPLE_PAY     => asset('/dashboard_assets/assets/images/payments/apple_pay.png'),
                static::MASTERCARD    => asset('/dashboard_assets/assets/images/payments/mastercard.png'),
                static::TABBY_PAY     => asset('/dashboard_assets/assets/images/payments/tabby.png'),
                static::TAMARA_PAY    => asset('/dashboard_assets/assets/images/payments/tamara.png'),
                static::DASBOARD      => asset('/dashboard_assets/assets/images/payments/dashboard.png'),
                static::CASH          => asset('/dashboard_assets/assets/images/payments/cash.png')
            ][$this->payment_method];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function shippingStatusName($locale = null)
    {
        if (!$locale) {
            $locale = app()->getLocale();
        }

        try {
            return [
                static::NEW                     => __(key: 'New', locale: $locale),
                static::LICENSE_IN_PROGRESS     => __(key: 'License In Progress', locale: $locale),
                static::READY_SHIPPING          => __(key: 'Shipped', locale: $locale),
                static::DELIVERY_IS_IN_PROGRESS => __(key: 'Delivering', locale: $locale),
                static::DELIVERED               => __(key: 'Delivered', locale: $locale),
                static::SHIPPING_CANCELED       => __(key: 'Shipping Canceled', locale: $locale),
            ][$this->shipping_status];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function shippingStatusBadge()
    {
        try {
            return [
                static::NEW                     => 'badge-primary-new',
                static::LICENSE_IN_PROGRESS     => 'badge-primary',
                static::READY_SHIPPING          => 'badge-warning-3',
                static::DELIVERY_IS_IN_PROGRESS => 'badge-warning deliver',
                static::DELIVERED               => 'badge-success',
                static::SHIPPING_CANCELED       => 'badge-danger',
            ][$this->shipping_status];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function shippingStatusColor()
    {
        try {
            return [
                static::NEW                     => [
                    'text_color' => "#3876FF",
                    'bg_color'   => "#3876FF10",
                ],
                static::LICENSE_IN_PROGRESS     => [
                    'text_color' => "#41439A",
                    'bg_color'   => "#41439A10",
                ],
                static::READY_SHIPPING          => [
                    'text_color' => "#FCC032",
                    'bg_color'   => "#FCC03210",
                ],
                static::DELIVERY_IS_IN_PROGRESS => [
                    'text_color' => "#2499B9",
                    'bg_color'   => "#2499B910",
                ],
                static::DELIVERED               => [
                    'text_color' => "#32CFA3",
                    'bg_color'   => "#32CFA310",
                ],
                static::SHIPPING_CANCELED       => [
                    'text_color' => "#FF0031",
                    'bg_color'   => "#FF003110",
                ],
            ][$this->shipping_status];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function arrivedStatusBadge()
    {
        try {
            return [
                static::PENDING             => 'badge-primary-new',
                static::ARRIVED             => 'badge-success',
                static::BOOKING_CANCELED    => 'badge-danger',
            ][$this->arrived_status];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function arrivedStatusName($locale = null)
    {
        if (!$locale) {
            $locale = app()->getLocale();
        }

        try {
            return [
                static::PENDING                 => __(key: 'New', locale: $locale),
                static::ARRIVED                 => __(key: 'Arrived', locale: $locale),
                static::BOOKING_CANCELED        => __(key: 'Canceled', locale: $locale),
            ][$this->arrived_status];
        } catch (\Throwable $th) {
            return '';
        }
    }



    public function arrivedStatusText()
    {
        try {
            return [
                static::PENDING                 => __('New'),
                static::ARRIVED                 => __('Arrived'),
                static::BOOKING_CANCELED        => __('Canceled'),
            ][$this->arrived_status];
        } catch (\Throwable $th) {
            return __('New');
        }
    }

    public function arrivedStatusColors()
    {
        try {
            return [
                static::PENDING => [
                    'text_color' => "#4C82F7",
                    'bg_color'   => "#4C82F712",
                ],
                static::ARRIVED => [
                    'text_color' => "#039474",
                    'bg_color'   => "#03947412",
                ],
                static::BOOKING_CANCELED    => [
                    'text_color' => "#FE310C",
                    'bg_color'   => "#F27D6812",
                ],
            ][$this->arrived_status];
        } catch (\Throwable $th) {
            return [
                'text_color' => "#4C82F7",
                'bg_color' => "#4C82F712",
            ];
        }
    }

    public function paymentMethodText()
    {
        if ($this->payed_by == 'applepay') {
            return __('Apple Pay');
        }
        try {
            return [
                static::VISA           => __('Visa'),
                static::BANK_TRANSFER  => __('Bank Transfer'),
                static::WALLET         => __('Wallet'),
                static::MADA           => __('Mada'),
                static::APPLE_PAY      => __('Apple Pay'),
                static::MASTERCARD     => __('Mastercard'),
                static::TABBY_PAY      => __('Tabby Pay'),
                static::TAMARA_PAY     => __('Tamara Pay'),
                static::DASBOARD       => __('Dashboard Pay'),
                static::CASH           => __('Cash On Delivery')
            ][$this->payment_method];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function checkPaymentMethod($method)
    {
        try {
            return $this->payment_method == [
                'VISA'          => static::VISA,
                'BANK_TRANSFER' => static::BANK_TRANSFER,
                'Wallet'        => static::WALLET,
                'MADA'          => static::MADA,
                'APPLE_PAY'     => static::APPLE_PAY,
                'MASTERCARD'    => static::MASTERCARD,
                'TABBY_PAY'     => static::TABBY_PAY,
                'TAMARA_PAY'    => static::TAMARA_PAY,
                'DASBOARD'      => static::DASBOARD,
                'CASH'          => static::CASH
            ][$method];
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function canPrintInvoice()
    {
        return $this->status != static::REVIEW && $this->status != static::DECLINED;
    }

    public function canPrintTextInTable()
    {
        return $this->payment_method == static::DASBOARD ||
            $this->payment_method == static::BANK_TRANSFER;
    }

    public function paymentImageWidth()
    {
        try {
            return [
                static::DASBOARD       => '20',
                static::TABBY_PAY      => '45',
                static::TAMARA_PAY      => '45',
                static::BANK_TRANSFER  => '20',
                static::VISA           => '45',
                static::WALLET           => '25',
            ][$this->payment_method];
        } catch (\Throwable $th) {
            return '45';
        }
    }

    public function shippingStatusText()
    {
        try {
            return [
                static::NEW                     => __('New'),
                static::LICENSE_IN_PROGRESS     => __('Preparation in Progress'),
                static::READY_SHIPPING          => __('Ready To Ship'),
                static::DELIVERY_IS_IN_PROGRESS => __('Delivery in Progress'),
                static::DELIVERED               => __('Deleverd'),
                static::SHIPPING_CANCELED       => __('Canceled'),
            ][$this->shipping_status];
        } catch (\Throwable $th) {
            return __('New');
        }
    }


    public function cardName()
    {
        if (isset(json_decode($this->payment_details, true)['source']['name'])) {
            return json_decode($this->payment_details, true)['source']['name'];
        }
    }

    public function cardNumber()
    {
        if (isset(json_decode($this->payment_details, true)['source']['number'])) {
            return maskCreditCard(json_decode($this->payment_details, true)['source']['number']);
        }
    }

    public function referenceNumber()
    {
        if (isset(json_decode($this->payment_details, true)['source']['reference_number'])) {
            return json_decode($this->payment_details, true)['source']['reference_number'];
        }
    }
}
