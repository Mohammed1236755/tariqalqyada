<?php

namespace App\Livewire\Dashboard\Subscription;

trait BankTransfer
{

    public function activate()
    {
        if ($this->subscription) {
            return $this->activeSubscription();
        }

        return $this->activateOrder();
    }

    public function cancel()
    {
        if ($this->subscription) {
            return $this->cancelSubscription();
        }

        return $this->cancelOrder();
    }

    public function setBooking(\App\Models\Booking $booking)
    {
        $this->booking = $booking;
    }

    public function setOrder(\App\Models\Order $order)
    {
        $this->order = $order;
    }

    public function setSubscription(\App\Models\Subscription $subscription)
    {
        $this->subscription = $subscription;
    }

    public function activateOrder()
    {
        $this->order->load('client');

        if ($this->order and $this->order->status != \App\Models\Order::ACTIVE) {
            $this->order->update([
                'status'       => \App\Models\Order::ACTIVE,
            ]);
        }

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function activateBooking()
    {
        $this->booking->load('client');

        if ($this->booking and $this->booking->status != \App\Models\Booking::ACTIVE) {
            $this->booking->update([
                'status'       => \App\Models\Booking::ACTIVE,
            ]);
        }

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function activeSubscription()
    {
        if ($this->subscription and $this->subscription->status != \App\Models\Subscription::ACTIVE) {

            /** @var \App\Models\Client */
            $client = \App\Models\Client::find($this->subscription->client_id);

            $remainingMinutes = 0;

            $currentSubscription = $client->currentSubscription();

            \App\Models\Subscription::where('client_id', $this->subscription->client_id)->where('status', \App\Models\Subscription::ACTIVE)
                ->update([
                    'status' => \App\Models\Subscription::UPGREADED,
                ]);

            if ($currentSubscription and optional($currentSubscription->membership)->id == optional($this->subscription->membership)->id) {
                if (!\Carbon\Carbon::parse($currentSubscription->expire_date)->isPast()) {
                    $remainingMinutes = \Carbon\Carbon::parse($currentSubscription->expire_date)->diffInMinutes(now());
                }
            }

            $this->subscription->update([
                'status'       => \App\Models\Subscription::ACTIVE,
                'expire_date'  => now()->addMonths($this->subscription->package->months)->addMinutes(abs($remainingMinutes)),
                'type'         => $client->subscriptionType($this->subscription->package),
            ]);

            $client->alerts()->create([
                'title'    => __('Your subscription to :sub_name has been activated', ['sub_name' => optional($this->subscription->membership)->name ?? '-'], $client->locale),
                'content'  => __('now enrich the benefits of :sub_name', ['sub_name' => optional($this->subscription->membership)->name ?? '-'], $client->locale),
                'model'    => 'subscription',
                'model_id' => $this->subscription->id,
            ]);
        }

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function cancelOrder()
    {
        $this->order->update([
            'status' => \App\Models\Order::DECLINED,
        ]);

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function cancelBooking()
    {
        $this->booking->update([
            'status' => \App\Models\Booking::DECLINED,
        ]);

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function cancelSubscription()
    {
        $this->subscription->update([
            'status' => \App\Models\Subscription::DECLINED,
        ]);

        $this->dispatch('success', message: __('Updated Successfully'));
    }
}
