<?php

namespace App\Livewire;

use Illuminate\Support\Facades\File;
use Livewire\Component;

class IconSelect extends Component
{
    public $name = ''; // Default name

    public $title = null; // Default title

    public $value;

    public $old_value;

    public $isRequire;

    public $icons = []; // Array to store icons

    private $initialValue = null; // New private property to hold initial values

    protected $listeners = ['send-errors' => 'updateErrorBag'];

    public $firstError;

    public function mount($name, $title = null, $old = null, $isRequire = true)
    {
        $this->name = $name;

        $this->title = $title ?? $name;

        $this->isRequire = $isRequire;

        if ($old) {

            $this->old_value = $old;

            $this->initialValue = $old; // Store initial values

        }

        $this->value = $this->initialValue;

        // Load SVG icons from the public/dashboard_assets/assets/images/svg-icon/SVG directory
        $this->loadIcons();
    }


    // Load icons from the directory
    public function loadIcons()
    {
        // $iconPath = public_path('assets/svg-icon/SVG');
        // $icons = File::files($iconPath);
        // Filter and format the icons
        $this->icons = icons();

        // Emit the event to send the icons data to the frontend
        $this->dispatch('iconsLoaded', $this->icons);
    }


    public function newInputVal($newValue, $name = null)
    {
        $this->value = $newValue;
        $this->dispatch('updateAttribute', $newValue, $this->name);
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
        return view('livewire.icon-select');
    }
}
