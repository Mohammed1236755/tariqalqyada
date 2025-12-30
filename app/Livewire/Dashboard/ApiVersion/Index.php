<?php

namespace App\Livewire\Dashboard\ApiVersion;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\ApiVersion;
use App\Traits\LivewireCrudTrait;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait;

    public $classModel = \App\Models\ApiVersion::class;

    public $name;

    public $is_need_update = true;

    public $must_update = false;

    public $must_update_ios = false;

    public $must_update_android = false;

    public ApiVersion $apiVersion;

    public function pageTitle()
    {
        return __('Api Versions');
    }

    public function store()
    {
        $this->classModel::create(
            $this->validate([
                'name'                => ['required', 'max:255', Rule::unique('api_versions')->withoutTrashed()],
                'is_need_update'      => ['required'],
                'must_update'         => ['required'],
                'must_update_ios'     => ['required'],
                'must_update_android' => ['required'],
            ])
        );

        $this->restVars();

        $this->dispatch('close-modals', message: __('Stored Successfully'));
    }

    public function edit(ApiVersion $apiVersion)
    {
        $this->apiVersion             = $apiVersion;

        $this->name                   = $this->apiVersion->name;

        $this->is_need_update         = (bool) $this->apiVersion->is_need_update;
        $this->must_update            = (bool) $this->apiVersion->must_update;
        $this->must_update_ios        = (bool) $this->apiVersion->must_update_ios;
        $this->must_update_android    = (bool) $this->apiVersion->must_update_android;
    }

    public function update()
    {
        $this->apiVersion->update(
            $this->validate([
                'name'                => ['required', 'max:255', Rule::unique('api_versions')->withoutTrashed()->ignore($this->apiVersion->id)],
                'is_need_update'      => ['required'],
                'must_update'         => ['required'],
                'must_update_ios'     => ['required'],
                'must_update_android' => ['required'],
            ])
        );

        $this->restVars();

        $this->dispatch('close-modals', message: __('Updated Successfully'));
    }

    public function restVars()
    {
        $this->reset([
            'name',
            'must_update',
            'must_update_ios',
            'must_update_android',
        ]);

        $this->is_need_update = true;
    }

    #[TranslatedTitle('Api Versions')]
    public function render()
    {
        return view('livewire.dashboard.api-version.index', [
            'items' => $this->classModel::latest()
                ->paginate($this->per_page_select)
        ]);
    }
}
