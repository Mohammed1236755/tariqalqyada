<?php

namespace Modules\Onboarding\Livewire\Onboarding;

use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireSortableTrait;
use App\Traits\LivewireVisibleToggle;
use App\Livewire\Attributes\TranslatedTitle;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination, LivewireSortableTrait, LivewireVisibleToggle;

    public $classModel = \Modules\Onboarding\Models\Onboarding::class;

    #[TranslatedTitle('Onboardings')]
    public function render()
    {
        return view('onboarding::livewire.onboarding.index', [
            'items' => $this->classModel::orderBy('order')
                ->paginate($this->per_page_select)
        ]);
    }
}
