<?php

namespace Modules\Banner\Livewire\Banner;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Modules\Banner\Models\Banner;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireVisibleToggle;
use App\Traits\LivewireSortableTrait;
use App\Livewire\Attributes\TranslatedTitle;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait, WithFileUploads, LivewireSortableTrait, LivewireVisibleToggle;

    public $classModel = Banner::class;

    public $image;

    public $url;

    public $visible = true;

    public Banner $banner;

    public function store()
    {
        $this->validate([
            'image'     => ['required', 'image', 'max:10240'],
            'url'       => ['nullable', 'url']
        ]);

        /** @var \App\Models\Banner */
        $banner = $this->classModel::create([
            'visible'   => $this->visible
        ]);

        $banner->addMediaFromString($this->image->get())
            ->usingFileName($this->image->getFilename())
            ->toMediaCollection('main');

        $this->restVars();

        $this->dispatch('close-modals', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    public function update()
    {
        $this->validate([
            'image'     => ['nullable', 'image', 'max:10240'],
            'url'       => ['nullable', 'url']
        ]);

        $this->banner->update([
            'visible'   => $this->visible,
            'url'       => $this->url
        ]);

        if ($this->image) {
            $this->banner->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        $this->restVars();

        $this->dispatch('close-modals', message: __('Updated Successfully'), uri: $this->indexRoute);
    }

    protected function restVars()
    {
        $this->pull('image', 'url');

        $this->visible = true;
    }

    public function edit(Banner $banner)
    {
        $this->banner   = $banner;
        $this->url      = $banner->url;
        $this->visible  = (bool) $banner->visible;
    }

    #[TranslatedTitle('Banners')]
    public function render()
    {
        return view('banner::livewire.banner.index', [
            'items' => $this->classModel::orderBy('order')
                ->paginate($this->per_page_select)
        ]);
    }
}
