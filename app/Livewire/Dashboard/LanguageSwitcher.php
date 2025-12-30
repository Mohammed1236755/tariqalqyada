<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageSwitcher extends Component
{
    public $locale;

    public function mount()
    {
        // Initialize the locale with the current application locale
        $this->locale = App::getLocale();
    }

    public function changeLocale($locale)
    {
        // Validate the locale
        if (!in_array($locale, ['en', 'ar'])) {
            abort(400, 'Invalid locale');
        }

        // Set the application locale
        App::setLocale($locale);

        // Store the locale in the session
        Session::put('locale', $locale);

        // Emit an event to notify other components (optional)
        $this->emit('localeChanged', $locale);

        // Redirect back to the previous page
        return redirect()->back();
    }

    public function render()
    {
        return view('livewire.language-switcher');
    }
}
