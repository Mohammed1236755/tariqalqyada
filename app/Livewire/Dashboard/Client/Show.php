<?php

namespace App\Livewire\Dashboard\Client;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Show extends Component
{
    use LivewireCrudTrait, WithPagination, WithFileUploads;

    public \App\Models\Client $client;

    public $classModel = \App\Models\Client::class;

    public $status;

    // for wallet
    public $amount;

    public $note;
    public $is_verified;

    public function mount()
    {
        $this->is_verified = $this->client->isVerified();

        $this->per_page_select = 50;
    }

    public function changeStatus()
    {
        $this->client->update([
            'status' => $this->status,
        ]);

        if (!$this->status) {
            $this->client->tokens()->delete();
        }

        $this->dispatch('close-modals', message: __('The operation was completed successfully'),);
    }


    public function toggleVerified()
    {
        $this->client->user_verified_at = $this->client->user_verified_at ? null : now();

        $this->client->save();

        $this->is_verified = $this->client->user_verified_at ? true : false;

        $this->dispatch('close-modals', message: __('The operation was completed successfully'));
    }

    public function addWallet()
    {
        $this->validate([
            'amount' => ['required', 'numeric', 'not_in:,0']
        ]);

        if ($this->amount < 0) {
            $this->client->confirmedWithdrawWallets(abs($this->amount), [
                'title'     => 'Dashboard',
                'note'  => $this->note
            ]);
        }

        if ($this->amount > 0) {
            $this->client->wallet->depositFloat(amount: abs($this->amount), confirmed: true, meta: [
                'title'     => 'Dashboard',
                'note'  => $this->note
            ]);
        }

        $this->pull('amount', 'note');

        $this->render();

        $this->dispatch('close-modals', message: __('The operation was completed successfully'));
    }

    #[TranslatedTitle('Show Details')]
    public function render()
    {
        return view('livewire.dashboard.client.show', [
            'totalBalance'              => $this
                ->client
                ->wallet
                ->balanceFloat,
            'transations'               => $this
                ->client
                ->transactions()
                ->with('wallet')
                ->where('confirmed', true)
                ->latest()
                ->paginate($this->per_page_select),
        ]);
    }
}
