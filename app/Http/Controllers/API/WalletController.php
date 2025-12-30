<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\Wallet\WalletPackageResource;
use App\Http\Resources\Transaction\GeneralResource as TransactionResource;

class WalletController extends Controller
{
    public function wallet()
    {
        $client = client();

        return customResource([
            'balance'         => to_fixed($client->totalBalance()),
        ]);
    }

    public function packages()
    {
        return resourceWithAdditional(
            WalletPackageResource::collection(
                \App\Models\WalletPackage::active()
                    ->get()
            )
        );
    }

    public function charge(Request $request)
    {
        Log::warning(json_encode($request->all()));
        $request->validate([
            'amount'    => 'required|numeric|min:1'
        ]);

        return resourceWithAdditional(
            TransactionResource::make(
                client()
                    ->wallet
                    ->depositFloat(amount: $request->amount, confirmed: false, meta: [
                        'title'     => 'Charge Wallet'
                    ])
            )
        );
    }

    public function moyasarVerify($payment_id, GeneralSettings $generalSettings)
    {
        \Moyasar\Moyasar::setApiKey($generalSettings->moyasar_sk);

        $paymentService = new \Moyasar\Providers\PaymentService();

        try {
            $payment = $paymentService->fetch($payment_id);
        } catch (\Throwable $th) {
            Log::error('WalletController@moyasarVerify' . $th->getMessage());

            setResponse(message: $th->getMessage(), status: false);

            return response()->json(emptyResource(), Response::HTTP_NOT_FOUND);
        }

        Log::info(json_encode($payment));

        if ($payment->status != 'paid') {

            setResponse(message: __('Payment failed'), status: false);

            return emptyResource();
        }

        if (is_numeric($payment->metadata['order_id'])) {
            /** @var \Bavix\Wallet\Models\Transaction */
            $transaction = \Bavix\Wallet\Models\Transaction::find($payment->metadata['order_id']);
        } else {
            /** @var \Bavix\Wallet\Models\Transaction */
            $transaction = \Bavix\Wallet\Models\Transaction::where('uuid', $payment->metadata['order_id'])->first();
        }

        if (!$transaction) {
            throw ValidationException::withMessages([
                'order_id' => __('order_id in meta data is required'),
            ]);
        }

        /** @var \App\Models\Client */
        $client = optional($transaction->wallet)->holder;

        if (!$client) {
            throw ValidationException::withMessages([
                'client_id' => __('Error')
            ]);
        }

        $client->wallet->safeConfirm($transaction);

        \Bavix\Wallet\Models\Transaction::withoutEvents(function () use ($transaction, $payment) {
            $transaction->update([
                'meta'  => array_merge($transaction->meta, ['payment' => json_encode($payment)])
            ]);
        });

        setResponse(message: __('Recharged Successfully'));

        return emptyResource();
    }

    public function transactions()
    {
        return collectionWithAdditional(
            TransactionResource::collection(
                client()
                    ->transactions()
                    ->with('wallet')
                    ->where('confirmed', true)
                    ->latest()
                    ->paginate()
            )
        );
    }
}
