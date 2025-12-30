<?php

namespace App\Livewire\Dashboard\Notice;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait;

    public $classModel = \App\Models\Notice::class;

    public $viewContent, $image, $viewTitle;

    public function setViewContent(\App\Models\Notice $notice)
    {
        $this->viewContent = $notice->content;

        $this->viewTitle = $notice->title;

        $this->image = $notice->image();
    }

    #[TranslatedTitle('Notices')]
    public function render()
    {
        return view('livewire.dashboard.notice.index', [
            'items' => $this->classModel::latest()
                ->paginate($this->per_page_select)
        ]);
    }
}
