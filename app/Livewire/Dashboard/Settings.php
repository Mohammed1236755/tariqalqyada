<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use Modules\Point\Models\Point;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Settings extends Component
{
    use WithFileUploads;

    // Tax.
    public $tax, $tax_number, $is_tax_active, $tax_on_merchant;

    // SMS
    public $sms_user_name, $sms_user_sender, $sms_api_key;

    // Payment
    public $moyasar_pk, $moyasar_sk, $tamara_token,$tabby_pk, $tabby_sk, $is_active_moyasar,$is_active_tamara, $is_active_tabby, $is_active_wallet, $is_active_bank_transfer, $is_active_applepay;

    // Bank transfer.
    public $bank_number, $iban, $company_name;

    public $bank_image, $bankFile;

    public $selectedCountries = [], $countrySearch;

    public $is_english_active;

    public $selectAll = false;

    public function mount()
    {
        $generalSettings = generalSettings();

        $this->tax              = $generalSettings->tax;
        $this->tax_number       = $generalSettings->tax_number;
        $this->is_tax_active    = $generalSettings->is_tax_active;
        $this->tax_on_merchant  = $generalSettings->tax_on_merchant;

        $this->sms_user_name     = $generalSettings->sms_user_name;
        $this->sms_user_sender   = $generalSettings->sms_user_sender;
        $this->sms_api_key       = $generalSettings->sms_api_key;

        $this->is_active_moyasar        = $generalSettings->is_active_moyasar;
        $this->is_active_tabby          = $generalSettings->is_active_tabby;
        $this->is_active_tamara         = $generalSettings->is_active_tamara;
        $this->is_active_wallet         = $generalSettings->is_active_wallet;
        $this->is_active_bank_transfer  = $generalSettings->is_active_bank_transfer;
        $this->is_active_applepay       = $generalSettings->is_active_applepay;

        $this->is_english_active         = $generalSettings->is_english_active;

        $this->moyasar_pk = $generalSettings->moyasar_pk;
        $this->moyasar_sk = $generalSettings->moyasar_sk;
        $this->tabby_pk   = $generalSettings->tabby_pk;
        $this->tabby_sk   = $generalSettings->tabby_sk;

        $this->tamara_token   = $generalSettings->tamara_token;

        $this->bank_number      = $generalSettings->bank_number;
        $this->iban             = $generalSettings->iban;
        $this->company_name   = $generalSettings->company_name;

        if ($generalSettings->bank_image and Storage::disk('public')->exists($generalSettings->bank_image)) {
            $this->bankFile             =  Storage::url($generalSettings->bank_image);
        }

        $this->selectedCountries = globalizationSettings()->countries;

        if (count($this->selectedCountries) == \App\Models\Country::count()) {
            $this->selectAll = true;
        }
    }

    public function saveTax()
    {
        $generalSettings  = generalSettings();

        $generalSettings->tax        =  $this->tax;
        $generalSettings->tax_number =  $this->tax_number;

        $generalSettings->is_tax_active   =  $this->is_tax_active;
        $generalSettings->tax_on_merchant =  $this->tax_on_merchant;

        $generalSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['general-settings']);

        Cache::forget('general-settings');

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function saveSMS()
    {
        $generalSettings  = generalSettings();

        $generalSettings->sms_user_name   =  $this->sms_user_name;
        $generalSettings->sms_user_sender =  $this->sms_user_sender;
        $generalSettings->sms_api_key     =  $this->sms_api_key;

        $generalSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['general-settings']);

        Cache::forget('general-settings');

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function savePayment()
    {
        $generalSettings  = generalSettings();

        $generalSettings->moyasar_pk   = $this->moyasar_pk;
        $generalSettings->moyasar_sk   = $this->moyasar_sk;
        $generalSettings->tabby_pk     = $this->tabby_pk;
        $generalSettings->tabby_sk     = $this->tabby_sk;

        $generalSettings->tamara_token     = $this->tamara_token;

        $generalSettings->is_active_moyasar        = $this->is_active_moyasar;
        $generalSettings->is_active_tabby          = $this->is_active_tabby;
        $generalSettings->is_active_wallet         = $this->is_active_wallet;
        $generalSettings->is_active_bank_transfer  = $this->is_active_bank_transfer;
        $generalSettings->is_active_applepay       = $this->is_active_applepay;

        $generalSettings->bank_number    = $this->bank_number;
        $generalSettings->iban           = $this->iban;
        $generalSettings->company_name = $this->company_name;

        if ($this->bankFile instanceof TemporaryUploadedFile) {
            if ($this->bank_image and Storage::disk('public')->exists($this->bank_image)) {
                Storage::disk('public')->delete($this->bank_image);
            }

            $this->bank_image = $this->bankFile->store('upload', 'public');

            $generalSettings->bank_image    = $this->bank_image;
        }

        $generalSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['general-settings', 'memberships', 'services']);

        Cache::forget('general-settings');

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function saveLanguage()
    {
        $generalSettings  = generalSettings();

        $generalSettings->is_english_active       = (bool) $this->is_english_active;

        $generalSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['general-settings']);

        Cache::forget('general-settings');

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function saveCountries()
    {
        $settings = globalizationSettings();

        $this->validate([
            'selectedCountries' => ['required', 'array', 'min:1']
        ]);

        $settings->countries = $this->selectedCountries;

        $settings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['globalization-settings']);

        Cache::forget('globalization-settings');

        Cache::forget('active-countries');

        defer(function () {
            Artisan::call('optimize:clear');

            Artisan::call('optimize');
        });

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function unsetBankFile()
    {
        unset($this->bankFile);
    }


    #[TranslatedTitle('Settings')]
    public function render()
    {
        return view('livewire.dashboard.settings', [
            'countries' => \App\Models\Country::when($this->countrySearch, function ($query) {
                $query->whereAny(['name->ar', 'name->en'], 'LIKE', '%' . $this->countrySearch . '%');
            })->get()
        ]);
    }
}
