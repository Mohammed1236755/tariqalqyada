<?php

namespace App\Livewire;

use App\Settings\GeneralSettings;
use Livewire\Component;

class LanguageTabs extends Component
{
    public $activeTab = 'ar'; // Default active tab

    public $name = ''; // Default name

    public $title = null; // Default title

    public $type = 'text'; // Default type

    public $inputs = [];
    public $maxlength = 255;

    public $is_active_eng = false;

    public $languages = ['ar', 'en'];

    public $value;

    public $old_value;

    public $isRequire;

    private $initialValue = ['ar' => null, 'en' => null]; // New private property to hold initial values

    protected $listeners = ['send-errors' => 'updateErrorBag'];

    public $firstError;

    public function mount($name, $type, $maxlength = 255 ,$title = null, $old = null, $isRequire = true,$isLang = true)
    {
        $this->is_active_eng = $isLang === false || $isLang === "false" ? false : app(GeneralSettings::class)->is_english_active ;

        $this->name = $name;

        $this->title = $title ?? $name;

        $this->type = $type;

        $this->maxlength = $maxlength;

        $this->isRequire = $isRequire;

        if ($old) {

            $this->old_value = $old;

            $this->initialValue = $old; // Store initial values

        }

        $this->value = $this->initialValue;
    }

    public function newInputVal($newValue, $name = null)
    {
        $newTransation = [];

        foreach ($this->languages as $lang) {

            if ($this->activeTab == $lang) {
                $newTransation[$lang] = $newValue;
            } else {
                $newTransation[$lang] = isset($this->value[$lang]) ? $this->value[$lang] : null;
            }
        }

        $this->value = array_merge($this->initialValue, $newTransation);
        $this->dispatch('updateAttribute', $newTransation, $this->name);
    }


    public function updateErrorBag($errors = [])
    {
        $this->pull('firstError');

        $this->resetErrorBag();

        foreach ($errors as $key => $value) {
            if (strpos($key, $this->name) !== 0) {
                unset($errors[$key]);
            }
        }

        foreach ($errors as $key => $error) {
            $this->addError($key, $error);
        }

        try {
            $this->firstError = collect(collect($errors)->first())->first();
        } catch (\Throwable $th) {
            $this->pull('firstError');
        }


        $this->render();
    }

    public function render()
    {
        return view('livewire.language-tabs');
    }
}
